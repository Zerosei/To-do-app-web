<?php

namespace App\Command;

use App\Service\NotificacionUsuario;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Entity\Usuario;

#[AsCommand(
    name: 'probar-mailer',
    description: 'Add a short description for your command',
)]
class ProbarMailerCommand extends Command
{
    public function __construct(
        private readonly NotificacionUsuario $notificacionUsuario
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('dry-run', null, InputOption::VALUE_NONE, 'Muestra la salida sin enviar correos');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $usuario = (new Usuario())
        ->setEmail('demo@example.com')
        ->setNombre('Usuario Demo')
        ->setRoles(['ROLE_USER']);

        if ($input->getOption('dry-run')) {
            $output->writeln('Dry-run: se generarían bienvenida y reset.');
            return Command::SUCCESS;
        }

        $bienvenida = $this->notificacionUsuario->enviarBienvenida($usuario);
        $reset = $this->notificacionUsuario->enviarResetPassword($usuario, 'Temp123!');

        $output->writeln(sprintf('Bienvenida: %s', $bienvenida ? 'OK' : 'FALLO'));
        $output->writeln(sprintf('Reset: %s', $reset ? 'OK' : 'FALLO'));
        $output->writeln('Revisa Mailtrap y copia la URL del mensaje para adjuntarla al informe.');

        return Command::SUCCESS;

    }
}
