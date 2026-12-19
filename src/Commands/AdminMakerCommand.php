<?php

namespace App\Commands;

use App\Entity\User;
use App\Repository\UserRepository;
use App\RoleEnum;
use App\Validator\PasswordRequirements;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(
    name: 'app:create-admin',
    description: 'Create a new admin user',
)]
readonly class AdminMakerCommand
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $passwordHasher,
        private UserRepository $userRepository,
        private ValidatorInterface $validator,
    ){}

    public function __invoke(
        InputInterface $input,
        OutputInterface $output
    ): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->writeln([
            'Youre are about to create an Admin user',
            '============',
        ]);

        $pseudo = $this->askPseudo($io);
        $email = $this->askEmail($io);
        $plainPassword = $this->askPassword($io);

        $user = new User();
        $hashPassword = $this->passwordHasher->hashPassword($user, $plainPassword);

        $user->setPseudo($pseudo)
            ->setEmail($email)
            ->setRoles([RoleEnum::User, RoleEnum::Admin])
            ->setPassword($hashPassword);

        $this->em->persist($user);
        $this->em->flush();

        return Command::SUCCESS;
    }

    private function askEmail(SymfonyStyle $io): string
    {
        $question = new Question('Choose an email for the new admin user ');
        $question->setValidator(function (?string $answer): string {
            if (null === $answer || !filter_var($answer, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Format d\'e-mail invalide.');
            }

            $answer = mb_strtolower(trim($answer));

            if (null !== $this->userRepository->findOneBy(['email' => $answer])) {
                throw new \RuntimeException('Cet e-mail est déjà utilisé.');
            }

            return $answer;
        });

        return $io->askQuestion($question);
    }

    private function askPseudo(SymfonyStyle $io): string
    {
        $question = new Question('Choose a pseudo for the new admin user ');
        $question->setValidator(function (?string $answer): string {
            if (empty($answer)) {
                throw new \RuntimeException('Pseudo invalide.');
            }

            if (null !==$this->userRepository->findOneBy(['pseudo' => $answer])) {
                throw new \RuntimeException('Ce pseudo est déjà utilisé.');
            }

            return $answer;
        });

        return $io->askQuestion($question);
    }

    private function askPassword(SymfonyStyle $io): string
    {
        $question = new Question('Choose a password for the new admin user ');
        $question->setValidator(function (?string $answer): string {
            $violations = $this->validator->validate($answer, new PasswordRequirements());

            if (count($violations) > 0) {
                $messages = [];
                foreach ($violations as $violation) {
                    $messages[] = $violation->getMessage();
                }
                throw new \RuntimeException(implode("\n", $messages));
            }

            return $answer;
        });

        return $io->askQuestion($question);
    }
}
