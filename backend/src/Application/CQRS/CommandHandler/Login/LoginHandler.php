<?php

namespace App\Application\CQRS\CommandHandler\Login;

use App\Application\CQRS\Command\Login;
//use App\Application\CQRS\CommandHandlerInterface;
//use App\Application\Exception\SynchronousCommandException;
//use App\Application\Security\SessionHandler;
//use App\Domain\Exception\EntityNotFoundException;
//use App\Domain\Repository\LoginLogRepositoryInterface;
//use App\Domain\Repository\UserRepositoryInterface;
//use App\Infrastructure\Security\JwtTokenGenerator;
//use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class LoginHandler implements CommandHandlerInterface
{
//    public function __construct(
//        private UserRepositoryInterface $userRepository,
//        private UserPasswordEncoderInterface $passwordEncoder,
//        private JwtTokenGenerator $jwtTokenGenerator,
//        private LoginLogRepositoryInterface $loginLogRepository,
//        private ?SessionHandler $sessionHandler = null, // opcjonalny, jeśli masz też login przez sesję
//    ) {}
//
//    public function __invoke(Auth $command): array
//    {
//        try {
//            $user = $this->userRepository->findOneByLogin($command->getEmail());
//        } catch (EntityNotFoundException) {
//            throw new SynchronousCommandException('Nieprawidłowy login lub hasło.');
//        }
//
//        if (!$this->passwordEncoder->isPasswordValid($user, $command->getPassword())) {
//            throw new SynchronousCommandException('Nieprawidłowy login lub hasło.');
//        }
//
//        // Utworzenie logu logowania
//        // $this->loginLogRepository->create($user);
//
//        // Opcjonalna aktualizacja sesji (jeśli używasz również stanu sesyjnego)
//        if ($this->sessionHandler) {
//            $this->sessionHandler->updateValidSession($user);
//        }
//
//        // Wygenerowanie JWT
//        $token = $this->jwtTokenGenerator->createToken($user);
//
//        return [
//            'token' => $token,
//            'user' => [
//                'id' => $user->getId(),
//                'email' => $user->getEmail(),
//                'roles' => $user->getRoles(),
//            ],
//        ];
//    }
}
