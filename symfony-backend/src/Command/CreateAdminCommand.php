<?php

namespace App\Command;

use App\Entity\Usuario;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Crea un usuario administrador por defecto si no existe.'
)]
final class CreateAdminCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    private const ADMIN_EMAIL = 'admin@empresa.com';
    private const ADMIN_PASSWORD = 'TempAdm!2026#Seg';
    private const ADMIN_ROLES = '["ROLE_ADMIN"]';


    protected function configure(): void
    {
        $this
            ->addOption('email', null, InputOption::VALUE_REQUIRED, 'Email del administrador', self::ADMIN_EMAIL)
            ->addOption('password', null, InputOption::VALUE_REQUIRED, 'Contraseña temporal', self::ADMIN_PASSWORD)
            ->addOption('roles', null, InputOption::VALUE_REQUIRED, 'Roles en formato JSON: ["ROLE_ADMIN"]', self::ADMIN_ROLES)
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = (string) $input->getOption('email');
        $passwordPlano = (string) $input->getOption('password');
        $rolesJson = (string) $input->getOption('roles');

        
        try {
            $roles = json_decode($rolesJson, true);
            if (!is_array($roles)) {
                throw new \InvalidArgumentException('Los roles deben ser un array JSON válido.');
            }
        } catch (\Throwable $e) {
            $io->error(sprintf('Error al parsear roles JSON: %s', $e->getMessage()));
            return Command::FAILURE;
        }

        $io->title('Creación de administrador por defecto');
        $io->text(sprintf('Email objetivo: %s', $email));
        $io->text(sprintf('Roles: %s', implode(', ', $roles)));

        $usuarioExistente = $this->entityManager
            ->getRepository(Usuario::class)
            ->findOneBy(['email' => $email]);

        if ($usuarioExistente) {
            $io->warning('Ya existe un usuario con ese email. No se realizaron cambios.');
            return Command::SUCCESS;
        }

        $usuario = (new Usuario())
            ->setEmail($email)
            ->setNombre('Administrador')
            ->setRoles($roles);

        $usuario->setPassword($this->passwordHasher->hashPassword($usuario, $passwordPlano));

        $this->entityManager->persist($usuario);
        $this->entityManager->flush();

        $io->success('Administrador creado correctamente. Cambia la contraseña al iniciar sesión.');

        return Command::SUCCESS;
    }
}


