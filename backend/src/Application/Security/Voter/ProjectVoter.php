<?php

namespace App\Application\Security\Voter;

use App\Application\Security\Security;
use App\Domain\Entity\Project;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProjectVoter
   extends Voter
{
    const READ = 'read';
    const MANAGE = 'manage';

    protected function supports(string $attribute, $subject)
    {
        if (!in_array($attribute, [self::MANAGE, self::READ])) {
            return false;
        }

        if (!$subject instanceof Project) {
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

        /** @var Project $project */
        $project = $subject;

        return match ($attribute) {
            self::READ => $this->canRead($project, $user),
            self::MANAGE => $this->canManage($project, $user),
            default => false,
        };
    }

    private function canRead(Project $project, Profile $profile): bool
    {
        if (isset($profile->getPermissions()[Security::MODULE_PROJECT])
            && $profile->getPermissions()[Security::MODULE_PROJECT] === Security::ADMIN_ROOT) {
            return true;
        }

        if (!empty($profile->getUserId()) && $profile->getUserId() === $project->getCreatedBy()->getUuid()) {
            return true;
        }

        return false;
    }

    private function canManage(Project $project, Profile $profile): bool
    {
        if (isset($profile->getPermissions()[Security::MODULE_PROJECT])
            && $profile->getPermissions()[Security::MODULE_PROJECT] === Security::ADMIN_ROOT) {
            return true;
        }

        if (!empty($profile->getUserId()) && $project->getCreatedBy() !== null
            && $profile->getUserId() === $project->getCreatedBy()->getUuid()) {
            return true;
        }

        return false;
    }
}
