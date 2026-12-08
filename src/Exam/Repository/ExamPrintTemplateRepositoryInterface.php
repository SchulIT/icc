<?php

namespace App\Exam\Repository;

use App\Exam\Entity\ExamPrintTemplate;
use App\Framework\Repository\PaginatedResult;
use App\Framework\Repository\PaginationQuery;

interface ExamPrintTemplateRepositoryInterface {

    public function findOneByUuid(string $uuid): ?ExamPrintTemplate;

    /**
     * @return ExamPrintTemplate[]
     */
    public function findAll(): array;

    /**
     * @param PaginationQuery $paginationQuery
     * @return PaginatedResult<ExamPrintTemplate>
     */
    public function findPaginated(PaginationQuery $paginationQuery): PaginatedResult;

    public function persist(ExamPrintTemplate $examPrintTemplate): void;

    public function remove(ExamPrintTemplate $examPrintTemplate): void;
}
