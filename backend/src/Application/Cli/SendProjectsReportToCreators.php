<?php

namespace App\Application\Cli;

use App\Domain\Entity\Project;
use App\Domain\Entity\Dictionary;
use App\Domain\Repository\ProjectRepositoryInterface;
use App\Infrastructure\Service\ReportService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Ramsey\Uuid\Uuid;
use Vtiful\Kernel\Excel;

class SendProjectsReportToCreators extends Command
{
    public static $defaultName = 'app:send-projects-report';

    public function __construct(
        private ProjectRepositoryInterface $projectRepository,
        private ReportService $reportService,
        private MailerInterface $mailer,
        private emailProjects $emailProjects,
        private string $tmpDir,
        private int $batchSize = 100
    )
    {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('<info>Rozpoczynanie generowania i wysyłania raportów...</info>');

        $page = 1;
        $totalProjectsProcessed = 0;
        $totalEmailsSent = 0;
        
        // Pobieramy wszystkie projekty z paginacją
        while ($projects = $this->projectRepository->getList(
            [], // puste filtry - wszystkie projekty
            ($page - 1) * $this->batchSize,
            $this->batchSize,
            null, // userId
            [], // userPermissions - pusta tablica lub wszystkie uprawnienia
            'createdAt', // sortowanie
            'ASC'
        )) {
            if (empty($projects)) {
                break;
            }

            $output->writeln(sprintf('Przetwarzanie partii %d projektów...', count($projects)));

            foreach ($projects as $project) {
                $this->processProject($project, $output);
                $totalProjectsProcessed++;
            }

            $page++;
        }

        $output->writeln('<info>Zakończono!</info>');
        $output->writeln(sprintf('Przetworzono projektów: %d', $totalProjectsProcessed));
        $output->writeln(sprintf('Wysłano emaili: %d', $totalEmailsSent));

        return Command::SUCCESS;
    }

    private function processProject(Project $project, OutputInterface $output): void
    {
        try {
            $creator = $project->getCreatedBy();
            if (!$creator) {
                $output->writeln(sprintf('<comment>Projekt ID %d - brak twórcy, pomijam</comment>', $project->getId()));
                return;
            }

            $emailAddress = $creator->getEmail();
            if (!$emailAddress) {
                $output->writeln(sprintf('<comment>Projekt ID %d - twórca bez emaila, pomijam</comment>', $project->getId()));
                return;
            }

            // Generuj raport dla pojedynczego projektu
            $reportFilePath = $this->generateProjectReport($project);
            
            // Wyślij email
            $this->sendReportEmail($project, $emailAddress, $reportFilePath);
            
            $output->writeln(sprintf('<info>Projekt ID %d - raport wysłany do %s</info>', $project->getId(), $emailAddress));
            
            // Posprzątaj - usuń plik tymczasowy
            if (file_exists($reportFilePath)) {
                unlink($reportFilePath);
            }

        } catch (\Exception $e) {
            $output->writeln(sprintf('<error>Błąd przy projekcie ID %d: %s</error>', $project->getId(), $e->getMessage()));
        }
    }

    private function generateProjectReport(Project $project): string
    {
        $fileName = Uuid::uuid4()->toString() . '.xlsx';
        $filePath = $this->tmpDir . '/' . $fileName;
        
        $writer = $this->reportService->createConstMemoryWriter($filePath, 'Projekt - ' . $project->getName());
        $this->writeHeader($writer);
        $this->writeProjectRow($writer, $project, 1);
        $writer->output();

        return $filePath;
    }

    private function writeHeader(Excel $writer): void
    {
        $header = [
            'Data utworzenia' => 14,
            'Nazwa' => 20,
            'Status' => 15,
            'Priorytet' => 12,
            'Opis' => 30,
            'Przewidywana data zakończenia' => 20,
            'Ilość zadań' => 12,
            'Ilość zadań aktywnych' => 18,
            'Klient' => 20,
            'Branża' => 15,
            'Budżet' => 12,
        ];
        $this->reportService->writeHeader($writer, array_keys($header), array_values($header));
    }

    private function writeProjectRow(Excel $writer, Project $project, int $row): void
    {
        $tasks = $project->getTasks();
        $totalTasks = count($tasks);
        
        $activeTasksCount = 0;
        foreach ($tasks as $task) {
            if ($task->getStatus() && $task->getStatus()->getKey() === Dictionary::TASK_STATUS_ACTIVE) {
                $activeTasksCount++;
            }
        }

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

    private function sendReportEmail(Project $project, string $toEmail, string $reportFilePath): void
    {
        $projectName = $project->getName();
        $currentDate = date('Y-m-d H:i');
        
        $email = (new Email())
            ->from('emailProjects')
            ->to($toEmail)
            ->subject("Raport projektu: {$projectName} - {$currentDate}")
            ->html($this->getEmailHtmlContent($project))
            ->text($this->getEmailTextContent($project));
        
        // Dołącz raport jako załącznik
        $email->attachFromPath($reportFilePath, "raport_projektu_{$projectName}.xlsx", 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        
        $this->mailer->send($email);
    }

    private function getEmailHtmlContent(Project $project): string
    {
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f4f4f4; padding: 10px; border-radius: 5px; }
        .project-info { margin: 20px 0; }
        .footer { margin-top: 30px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Raport projektu: {$project->getName()}</h2>
            <p>Wygenerowano: {$currentDate}</p>
        </div>
        
        <div class="project-info">
            <p><strong>Status:</strong> {$project->getStatus()?->getName()}</p>
            <p><strong>Priorytet:</strong> {$project->getPriority()?->getName()}</p>
            <p><strong>Klient:</strong> {$project->getCustomerName()}</p>
            <p><strong>Budżet:</strong> {$project->getBudget()} PLN</p>
            <p><strong>Opis:</strong> {$project->getDescription()}</p>
        </div>
        
        <p>W załączeniu znajdziesz szczegółowy raport projektu w formacie Excel.</p>
        
        <div class="footer">
            <p>Ten email został wygenerowany automatycznie.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }

    private function getEmailTextContent(Project $project): string
    {
        $currentDate = date('Y-m-d H:i');
        
        return <<<TEXT
Raport projektu: {$project->getName()}
Wygenerowano: {$currentDate}

Szczegóły projektu:
- Status: {$project->getStatus()?->getName()}
- Priorytet: {$project->getPriority()?->getName()}
- Klient: {$project->getCustomerName()}
- Branża: {$project->getCustomerIndustry()}
- Budżet: {$project->getBudget()} PLN
- Opis: {$project->getDescription()}

W załączeniu znajdziesz szczegółowy raport projektu w formacie Excel.

Ten email został wygenerowany automatycznie.
TEXT;
    }
}