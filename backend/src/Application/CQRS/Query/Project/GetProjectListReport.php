<?php

namespace App\Application\CQRS\Query\Project;

use App\Application\Cqrs\Paginator;
use App\Application\Cqrs\QueryParams\Project\GetProjectListParams;
use App\Application\Cqrs\QueryResult\FileResult;
use App\Domain\Entity\Project;
use App\Domain\Repository\ProjectRepositoryInterface;
use App\Infrastructure\Service\ReportService;
use Ramsey\Uuid\Uuid;
use Vtiful\Kernel\Excel;

class GetProjectListReport
{
    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
        private Paginator $paginator,
        private ReportService $reportService,
        private string $tmpDir,
    )
    {
    }

    public function query(GetProjectListParams $params): FileResult
    {
        $page = 1;
        $pageSize = 100;
        $row = 1;

        $writer = $this->reportService->createConstMemoryWriter(
            $this->tmpDir . '/' . Uuid::uuid4() . '.xlsx',
            'Projekty'
        );
        $this->writeHeader($writer);

        while ($data = $this->projectRepository->getList(
            $params->getFilters(),
            $this->paginator->getOffset($page, $pageSize),
            $pageSize,
            $params->getProfile()?->getRegionalId(),
            $params->getProfile()?->getUserId(),
            $params->getUserPermissions(),
            $params->getSortBy(),
            $params->getSortOrder(),
        )) {
            foreach ($data as $project) {
                $this->writeRow($writer, $project, $row);
                $row++;
            }

            $page++;
        }

        $result = $writer->output();

        // Definiujemy dane pliku
        return new FileResult(
            filepath: $result,
            mime: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', //Format 
            filename: 'projekty_' . date('Y_m_d') . '.xlsx', //Nazwa
        );
    }

    private function writeHeader(Excel $writer): void
    {
        // Nazwy naglowkow kolumn oraz ich szerokość
        $header = [
            'Data utworzenia' => 14,
            'Nazwa' => 10,
            'Status' => 10,
            'Priorytet' => 10,
            'Opis' => 10,
            'Przewidywana data zakończenia' => 10,
            'Ilość zadań' => 10,
            'Ilość zadań aktywnych' => 10,
            'Klient' => 10,
            'Branża' => 10,
            'Budżet' => 10,
        ];
        $this->reportService->writeHeader($writer, array_keys($header), array_values($header));
    }

    private function writeRow(Excel $writer, Project $project, int $row): void
    {
        // Pobieranie wszystkich zadań projektu
        $tasks = $project->getTasks();
        $totalTasks = count($tasks);
        // Zliczanie zadań ze statusem aktywne
        $activeTasksCount = 0;
        foreach ($tasks as $task) {
            if ($task->getStatus() && $task->getStatus()->getKey() === Dictionary::TASK_STATUS_ACTIVE) {
                $activeTasksCount++;
            }
        }
        // W tej samej kolejności co nagłówki wpisujemy ścieżki do danych
        $this->reportService->writeRow($writer, [
            $project->getCreatedAt()?->setTimezone(new \DateTimeZone('Europe/Warsaw'))->format('Y-m-d H:i'),
            $project->getName(),
            $project->getStatus()?->getName(),
            $project->getPriority()?->getName(),
            $project->getDescription(),
            $project->getPredictedEndDate()?->format('Y-m-d'),
            $totalTasks,
            $activeTasksCount,
            $project->getCustomerName(),
            $project->getCustomerIndustry(),
            $project->getBudget(),
        ], $row);
    }
}