<?php


namespace App\Application\Validator;


use App\Infrastructure\Doctrine\Repository\ProjectRepository;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class UniqueProjectNameValidator
//    extends ConstraintValidator
{

    public function __construct(
//        private ProjectRepository $projectRepository
    )
    {
    }

//    public function validate($value, Constraint $constraint)
//    {
//
//        if (null === $value || '' === $value) {
//            return;
//        }
//
//        if (!$value instanceof UniqueProjectNameInterface) {
//            throw new UnexpectedTypeException($value, UniqueProjectNameInterface::class);
//        }
//
//        if($value->getIndividualName() !== null and $this->projectNameRepository->codeExists($value->getIndividualName())){
//            $this->context->buildViolation('Projekt z taką nazwą już istnieje')
//                ->atPath('name')
//                ->addViolation();
//        }
//    }
}
