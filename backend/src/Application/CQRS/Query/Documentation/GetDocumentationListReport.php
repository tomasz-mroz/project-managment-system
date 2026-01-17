<?php


namespace App\Application\CQRS\Query\Documentation;


use App\Application\CQRS\Paginator;
use App\Application\CQRS\QueryParams\Documentation\GetDocumentationListParams;
use App\Application\CQRS\QueryResult\FileResult;
use App\Domain\Entity\Documentation;
use App\Domain\Repository\DocumentationRepositoryInterface;
use App\Infrastructure\Service\ReportService;
use Ramsey\Uuid\Uuid;
use Vtiful\Kernel\Excel;

class GetDocumentationListReport
{
    public function __construct(
        private DocumentationRepositoryInterface $documentationRepository,
        private Paginator $paginator,
        private ReportService $reportService,
        private string $tmpDir,
    )
    {
    }

    public function query(GetDocumentationListParams $params): FileResult
    {
        $page = 1;
        $pageSize = 100;
        $row = 1;

        $writer = $this->reportService->createConstMemoryWriter(
            $this->tmpDir . '/' . Uuid::uuid4() . '.xlsx',
            'Dokumentacje'
        );
        $this->writeHeader($writer);

        while ($data = $this->documentationRepository->getList(
            $params->getFilters(),
            $this->paginator->getOffset($page, $pageSize),
            $pageSize,
            $params->getUser()?->getUserId(),
            $params->getUserPermissions(),
            $params->getSortBy(),
            $params->getSortOrder(),
        )) {
            foreach ($data as $documentation) {
                $this->writeRow($writer, $documentation, $row);
                $row++;
            }

            $page++;
        }

        $result = $writer->output();

        return new FileResult(
            filepath: $result,
            mime: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            filename: 'Dokumentacje_' . date('Y_m_d') . '.xlsx',
        );
    }

    private function writeHeader(Excel $writer): void
    {
        $header = [
            'Data utworzenia' => 14,
            'Nazwa' => 10,
            'Zadanie' => 14,
            'Dane' => 15,
            'Utworzone przez' => 10,
        ];

        $this->reportService->writeHeader($writer, array_keys($header), array_values($header));
    }

    private function writeRow(Excel $writer, Documentation $documentation, int $row): void
    {

        $this->reportService->writeRow($writer, [
            $documentation->getCreatedAt()?->setTimezone(new \DateTimeZone('Europe/Warsaw'))->format('Y-m-d H:i'),
            $documentation->getName(),
            $documentation->getTask()?->getName(),
            $documentation->getData(),
            $documentation->getCreatedBy()?->getFullName(),
        ], $row);
    }
}
