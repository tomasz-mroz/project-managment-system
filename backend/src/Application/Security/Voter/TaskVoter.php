<?php

namespace App\Application\Security\Voter;

use App\Application\Security\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TaskVoter
   extends Voter
{
   const READ = 'read';
   const MANAGE = 'manage';

   protected function supports(string $attribute, $subject)
   {
       if (!in_array($attribute, [self::MANAGE, self::READ])) {
           return false;
       }

       if (!$subject instanceof Note) {
           return false;
       }

       return true;
   }

   protected function voteOnAttribute(string $attribute, $subject, TokenInterface $token)
   {
       $user = $token->getUser();

       if (!$user instanceof Profile) {
           // the user must be logged in; if not, deny access
           return false;
       }

       /** @var Task $task */
       $task = $subject;

       return match ($attribute) {
           self::READ => $this->canRead($task, $user),
           self::MANAGE => $this->canManage($task, $user),
           default => false,
       };
   }

   private function canRead(Task $task, Profile $profile): bool
   {
       // Sprawdzenie czy uprawnienia użytkownika w MODULE_PROJECT są na poziomie ADMIN_ROOT
       if (isset($profile->getPermissions()[Security::MODULE_PROJECT])
           && $profile->getPermissions()[Security::MODULE_PROJECT] === Security::ADMIN_ROOT) {
               //Jeśli są, zwracamy true = może przeglądać
           return true;
       }

       // Sprawdzenie czy dane zadanie zostało utworzone przez użytkownika
       if (!empty($profile->getUserId()) && $profile->getUserId() === $note->getCreatedBy()->getUuid()) {
           //Jeśli tak, zwracamy true = może przeglądać zadania które sam utworzył
           return true;
       }

               // Sprawdzenie czy dany uzytkownik jest przypisany do zadania
       if (!empty($profile->getUserId()) && $profile->getUserId() === $note->getCreatedBy()->getUuid()) {
           //Jeśli tak, zwracamy true = może przeglądać zadania do ktorych jest przypisany
           return true;
       }

       // jeśli żaden z warunków nie został spełniony zwracamy false, szczególy zadania nie zostaną wyświetlone i zostanie zwrócony błąd autoryzacji
       return false;
   }

   private function canManage(Note $note, Profile $profile): bool
   {
       // Sprawdzenie czy uprawnienia użytkownika w MODULE_PROJECT są na poziomie ADMIN_ROOT
       if (isset($profile->getPermissions()[Security::MODULE_PROJECT])
           && $profile->getPermissions()[Security::MODULE_PROJECT] === Security::ADMIN_ROOT) {
               //Jeśli są, zwracamy true = może edytować
           return true;
       }

       // Sprawdzenie czy dane zadanie zostało utworzone przez użytkownika
       if (!empty($profile->getUserId()) && $profile->getUserId() === $note->getCreatedBy()->getUuid()) {
           //Jeśli tak, zwracamy true = może edytować zadania które sam utworzył
           return true;
       }

       return false;
   }
}
