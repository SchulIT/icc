<?php

namespace App\Exam\Repository;

use App\Exam\Entity\ExamPrintTemplate;
use App\Framework\Repository\AbstractRepository;
use App\Framework\Repository\PaginatedResult;
use App\Framework\Repository\PaginationQuery;
use Override;
use SortDirection;

class ExamPrintTemplateRepository extends AbstractRepository implements ExamPrintTemplateRepositoryInterface {

    #[Override]
    public function findAll(): array {
        return $this->em->getRepository(ExamPrintTemplate::class)->findBy([], ['name' => SortDirection::Ascending]);
    }

    #[Override]
    public function findPaginated(PaginationQuery $paginationQuery): PaginatedResult {
        $qb = $this->em->createQueryBuilder()
            ->select('t')
            ->from(ExamPrintTemplate::class, 't')
            ->orderBy('t.name', SortDirection::Ascending);

        return PaginatedResult::fromQueryBuilder($qb, $paginationQuery);
    }

    #[Override]
    public function persist(ExamPrintTemplate $examPrintTemplate): void {
        $this->em->persist($examPrintTemplate);
        $this->em->flush();
    }

    #[Override]
    public function remove(ExamPrintTemplate $examPrintTemplate): void {
        $this->em->remove($examPrintTemplate);
        $this->em->flush();
    }

    #[Override]
    public function findOneByUuid(string $uuid): ?ExamPrintTemplate {
        return $this->em->getRepository(ExamPrintTemplate::class)->findOneBy(['uuid' => $uuid]);
    }
}
