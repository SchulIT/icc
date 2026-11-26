<?php

namespace App\ParentsDay\Import;

use App\ParentsDay\Entity\ParentsDayTeacherRoom;
use App\Common\Entity\Room;
use App\Common\Entity\Teacher;
use App\ParentsDay\Repository\ParentsDayTeacherRoomRepositoryInterface;
use App\Book\Repository\RoomRepositoryInterface;
use App\Common\Repository\TeacherRepositoryInterface;
use App\Framework\Utils\ArrayUtils;
use League\Csv\Reader;

readonly class ParentsDayTeacherRoomImporter {
    public function __construct(
        private ParentsDayTeacherRoomRepositoryInterface $repository,
        private TeacherRepositoryInterface $teacherRepository
    ) { }

    public function import(ImportRequest $request): ImportResult {
        $this->repository->beginTransaction();
        $this->repository->removeByParentsDay($request->parentsDay);

        $reader = Reader::fromString($request->csv->getContent());
        $reader->setHeaderOffset(0);
        $reader->setDelimiter($request->delimiter);
        $reader->setEscape('');

        $teachers = ArrayUtils::createArrayWithKeys(
            $this->teacherRepository->findAll(),
            fn(Teacher $teacher): string => $teacher->getAcronym()
        );

        $importCount = 0;
        $ignoredTeachers = [ ];
        $ignoredRooms = [ ];
        $alreadyAddedTeachers = [ ]; // prevent duplicates

        foreach($reader->getRecords() as $record) {
            $teacherAcronym = $record[$request->teacherHeader];
            $roomName = $record[$request->roomHeader];

            $teacher = null;

            if(in_array($teacherAcronym, $alreadyAddedTeachers)) {
                continue;
            }

            if(!empty($teacherAcronym)) {
                $teacher = $teachers[$teacherAcronym] ?? null;
            }

            if(!empty($roomName)) {
                $room = $rooms[$roomName] ?? null;
            }

            if($roomName === null || $teacher === null) {
                $ignoredRooms[] = $roomName;
                $ignoredTeachers[] = $teacherAcronym;

                continue;
            }

            $teacherRoom = (new ParentsDayTeacherRoom())
                ->setParentsDay($request->parentsDay)
                ->setTeacher($teacher)
                ->setRoomName($roomName);

            $alreadyAddedTeachers[] = $teacherAcronym;

            $this->repository->persist($teacherRoom);
            $importCount++;
        }

        $this->repository->commit();

        return new ImportResult($ignoredTeachers, $ignoredRooms, $importCount);
    }
}
