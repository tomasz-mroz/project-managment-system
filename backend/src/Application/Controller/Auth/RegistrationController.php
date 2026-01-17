<?php

namespace App\Application\Controller\Auth;

use App\Domain\Entity\Users;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    public function __construct(private EmailVerifier $emailVerifier)
    {
    }

    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        try {
            $data = json_decode($request->getContent(), true);

            if (!$data || !isset($data['email'], $data['password'])) {
                return $this->json(['error' => 'Missing email or password'], 400);
            }

            $user = new Users();
            $user->setEmail($data['email']);
            $user->setName($data['username']);
            $user->setPassword($passwordHasher->hashPassword($user, $data['password']));

            $entityManager->persist($user);
            $entityManager->flush();

            // Zwracamy komunikat sukcesu
            return $this->json([
                'success' => true,
                'message' => 'Zarejestrowano! Mozesz sie zalogowac',
                'user' => [
                    'id' => $user->getId(),
                    'email' => $user->getEmail()
                ]
            ], 201);

        } catch (\Exception $e) {
            return $this->json([
                'error' => 'Registration failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
