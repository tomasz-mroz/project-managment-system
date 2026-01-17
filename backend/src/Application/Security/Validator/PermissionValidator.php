<?php


namespace App\Application\Security\Validator;


use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class PermissionValidator extends ConstraintValidator
{

    public function __construct(
        private AuthorizationCheckerInterface $authorizationChecker,
    )
    {
    }

    /**
     * @param mixed $value
     * @param Permission|Constraint $constraint
     */
    public function validate($value, Constraint $constraint)
    {
        // custom constraints should ignore null and empty values to allow
        // other constraints (NotBlank, NotNull, etc.) take care of that
        if (null === $value || '' === $value) {
            return;
        }

        if (!$this->authorizationChecker->isGranted($constraint->grant, $value)) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}
