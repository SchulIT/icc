<?php

namespace App\ParentsDay\Repository;

use App\Framework\Repository\AbstractTransactionalRepository;
use App\ParentsDay\Entity\ParentsDay;
use App\ParentsDay\Entity\ParentsDayTeacherRoom;
use App\Common\Entity\Room;
use App\Common\Entity\Teacher;
use App\ParentsDay\Repository\ParentsDayTeacherRoomRepositoryInterface;
use Doctrine\ORM\NoResultException;
use Override;

class ParentsDayTeacherRoomRepository extends AbstractTransactionalRepository implements ParentsDayTeacherRoomRepositoryInterface {

    #[Override]
    public function findAllByParentsDay(ParentsDay $parentsDay): array {
        return $this->em->getRepository(ParentsDayTeacherRoom::class)->findBy(['parentsDay' => $parentsDay]);
    }

    #[Override]
    public function persist(ParentsDayTeacherRoom $parentsDayTeacherRoom): void {
        $this->em->persist($parentsDayTeacherRoom);
        $this->flushIfNotInTransaction();
    }

    #[Override]
    public function remove(ParentsDayTeacherRoom $parentsDayTeacherRoom): void {
        $this->em->remove($parentsDayTeacherRoom);
        $this->flushIfNotInTransaction();
    }

    #[Override]
    public function removeByParentsDay(ParentsDay $parentsDayTeacherRoom): int {
        return $this->em
            ->createQueryBuilder()
            ->delete(ParentsDayTeacherRoom::class, 'r')
            ->where('r.parentsDay = :parentsDayTeacherRoom')
            ->setParameter('parentsDayTeacherRoom', $parentsDayTeacherRoom)
            ->getQuery()
            ->execute();
    }

    #[Override]
    public function findRoomNameByTeacherAndParentsDay(Teacher $teacher, ParentsDay $parentsDay): ?string {
        $qb = $this->em->createQueryBuilder();

        try {
            return $qb
                ->select('i.roomName')
                ->from(ParentsDayTeacherRoom::class, 'i')
                ->where('i.parentsDay = :parentsDay')
                ->andWhere('i.teacher = :teacher')
                ->setParameter('parentsDay', $parentsDay)
                ->setParameter('teacher', $teacher)
                ->setMaxResults(1)
                ->getQuery()
                ->getSingleScalarResult();
        } catch (NoResultException $e) {
            return null;
        }
    }
}
