<?php

namespace App\Application\Cli;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class TestMail extends Command
{
    public static $defaultName = 'app:test_mail';

    public function __construct(
        private MailerInterface $mailer
    )
    {
        parent::__construct();
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            $email = (new Email())
                ->to('tomaszmroz99@gmail.com')
                ->from('tomaszmroz99@gmail.com', 'My Company Name')
                ->subject('tesr')
                ->text('you can also add TEXT part')
                ->html('or you can use HTML instead template_id');
            
            $this->mailer->send($email);
            
            $output->writeln('<info>Email został wysłany pomyślnie!</info>');
            return Command::SUCCESS;
            
        } catch (\Exception $e) {
            $output->writeln('<error>Błąd podczas wysyłania emaila: ' . $e->getMessage() . '</error>');
            return Command::FAILURE;
        }
    }
}