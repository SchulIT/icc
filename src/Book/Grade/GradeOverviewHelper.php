<?php

namespace App\Book\Grade;

use App\Book\Entity\TuitionGrade;
use App\Book\Entity\TuitionGradeCategory;
use App\Book\Repository\TuitionGradeRepositoryInterface;
use App\Book\StudentsResolver;
use App\Common\Entity\Grade;
use App\Common\Entity\GradeMembership;
use App\Common\Entity\Section;
use App\Common\Entity\Student;
use App\Common\Entity\Tuition;
use App\Common\Repository\StudyGroupMembershipRepositoryInterface;
use App\Common\Repository\TuitionRepositoryInterface;
use App\Common\Sorting\StudentStrategy;
use App\Common\Sorting\TuitionGradeCategoryStrategy;
use App\Common\Sorting\TuitionStrategy;
use App\Framework\Sorting\Sorter;
use App\Framework\Utils\ArrayUtils;

class GradeOverviewHelper {

    public function __construct(private readonly TuitionGradeRepositoryInterface $tuitionGradeRepository, private readonly TuitionRepositoryInterface $tuitionRepository, private readonly StudentsResolver $studentsResolver, private readonly Sorter $sorter, private readonly StudyGroupMembershipRepositoryInterface $studyGroupMembershipRepository) { }

    public function computeOverviewForStudent(Student $student, Section $section): GradeOverview {
        $tuitions = $this->tuitionRepository->findAllByStudents([$student], $section);
        $categories = [ ];

        foreach($tuitions as $tuition) {
            $gradeCategories = $tuition->getGradeCategories()->toArray();
            foreach($gradeCategories as $category) {
                $categories[$category->getId()] = new Category($tuition, $category);
            }
        }

        $this->sorter->sort($categories, CategoryStrategy::class);

        $grades = ArrayUtils::createArrayWithKeys(
            $this->tuitionGradeRepository->findAllByStudent($student, $section),
            fn(TuitionGrade $grade) => sprintf('%s_%s', $grade->getTuition()->getId(), $grade->getCategory()->getId())
        );

        $this->sorter->sort($tuitions, TuitionStrategy::class);

        $rows = [ ];
        foreach($tuitions as $tuition) {
            if($tuition->getGradeCategories()->count() === 0) {
                continue;
            }

            $data = [ ];

            foreach($tuition->getGradeCategories() as $category) {
                $key = sprintf('%s_%s', $tuition->getId(), $category->getId());
                $data[sprintf('%s_%s', $tuition->getUuid()->toString(), $category->getUuid()->toString())] = $grades[$key] ?? null;
            }

            $membership = $this->studyGroupMembershipRepository->findForStudentAndStudyGroup($student, $tuition->getStudyGroup());
            $rows[] = new GradeRow($tuition, $membership, $data);
        }

        return new GradeOverview($student, $categories, $rows);
    }

    public function computeOverviewForTuition(Tuition $tuition): ?GradeOverview {
        $categories = $tuition->getGradeCategories()->toArray();

        if(count($categories) === 0) {
            return null;
        }

        $grades = ArrayUtils::createArrayWithKeys(
            $this->tuitionGradeRepository->findAllByTuition($tuition),
            fn(TuitionGrade $grade) => sprintf('%s_%s', $grade->getStudent()->getId(), $grade->getCategory()->getId())
        );

        $rows = [ ];
        /** @var Student[] $students */
        $students = $this->studentsResolver->resolve($tuition, true, true);
        $this->sorter->sort($students, StudentStrategy::class);

        foreach($students as $student) {
            $data = [ ];

            foreach($categories as $category) {
                $key = sprintf('%s_%s', $student->getId(), $category->getId());
                $data[sprintf('%s_%s', $tuition->getUuid()->toString(), $category->getUuid()->toString())] = $grades[$key] ?? null;
            }

            $membership = $this->studyGroupMembershipRepository->findForStudentAndStudyGroup($student, $tuition->getStudyGroup());
            $rows[] = new GradeRow($student, $membership, $data);
        }

        $this->sorter->sort($categories, TuitionGradeCategoryStrategy::class);
        $categories = array_map(fn(TuitionGradeCategory $category) => new Category($tuition, $category), $categories);

        $withMembership = array_filter($rows, fn(GradeRow $row) => $row->getStudyGroupMembership() !== null);
        $withoutMembership = array_filter($rows, fn(GradeRow $row) => $row->getStudyGroupMembership() === null);

        return new GradeOverview($tuition, $categories, array_merge($withMembership, $withoutMembership));
    }

    public function computeForGrade(Grade $grade, Section $section): GradeOverview {
        $tuitions = $this->tuitionRepository->findAllByGrades([$grade], $section);
        $students = $grade->getMemberships()
            ->filter(fn(GradeMembership $membership) => $membership->getSection()->getId() === $section->getId())
            ->map(fn(GradeMembership $membership) => $membership->getStudent())
            ->toArray();
        $categories = [ ];

        foreach($tuitions as $tuition) {
            $gradeCategories = $tuition->getGradeCategories()->toArray();
            $this->sorter->sort($gradeCategories, TuitionGradeCategoryStrategy::class);

            foreach($gradeCategories as $category) {
                $categories[sprintf('%d-%d', $tuition->getId(), $category->getId())] = new Category($tuition, $category);
            }
        }

        $this->sorter->sort($tuitions, TuitionStrategy::class);
        $this->sorter->sort($students, StudentStrategy::class);

        $rows = [ ];
        foreach($students as $student) {
            $grades = ArrayUtils::createArrayWithKeys(
                $this->tuitionGradeRepository->findAllByStudent($student, $section),
                fn(TuitionGrade $grade) => sprintf('%s_%s', $grade->getTuition()->getId(), $grade->getCategory()->getId())
            );

            $data = [ ];

            foreach($tuitions as $tuition) {
                if($tuition->getGradeCategories()->count() === 0) {
                    continue;
                }

                foreach($tuition->getGradeCategories() as $category) {
                    $key = sprintf('%s_%s', $tuition->getId(), $category->getId());
                    $data[sprintf('%s_%s', $tuition->getUuid()->toString(), $category->getUuid()->toString())] = $grades[$key] ?? null;
                }
            }

            $rows[] = new GradeRow($student, null, $data);
        }

        return new GradeOverview($grade, $categories, $rows);
    }
}
