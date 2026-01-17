<?php


namespace App\Application\Security\Validator;


use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class Permission extends Constraint
{

    public string $grant = 'manage';

    public string $message = 'Brak dostępu do wybranego obiektu';

//    public function validatedBy()
//    {
//        return PermissionValidator::class;
//    }
}
