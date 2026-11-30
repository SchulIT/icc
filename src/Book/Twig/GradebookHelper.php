<?php

namespace App\Book\Twig;

use App\Book\Entity\TuitionGradeCatalog;
use App\Common\Entity\Student;
use App\Common\Entity\StudyGroup;
use App\Common\Entity\StudyGroupMembership;
use App\Common\Entity\Tuition;
use App\Common\Repository\StudyGroupMembershipRepositoryInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class GradebookHelper extends AbstractExtension {

    public function __construct(
        private readonly StudyGroupMembershipRepositoryInterface $studyGroupMembershipRepository
    ) {

    }

    public function getFilters(): array {
        return [
            new TwigFilter('gradeCatalogColorMap', [ $this, 'colorMap'])
        ];
    }

    public function getFunctions(): array {
        return [
            new TwigFunction('get_membership', [ $this, 'getMembership']),
        ];
    }

    public function colorMap(TuitionGradeCatalog $catalog): array {
        $colorMap = [ ];

        foreach($catalog->getGrades() as $grade) {
            $colorMap[$grade->getValue()] = $grade->getColor();
        }

        return $colorMap;
    }

    public function getMembership(Student $student, StudyGroup $studyGroup): ?StudyGroupMembership {
        return $this->studyGroupMembershipRepository->findForStudentAndStudyGroup($student, $studyGroup);
    }
}
