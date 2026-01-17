<?php
namespace App\Application\Form\DataTransformer;

use App\Application\Form\Type\BooleanType;
use Symfony\Component\Form\DataTransformerInterface;

class BooleanTypeTransformer implements DataTransformerInterface
{
    /**
     * {@inheritdoc}
     */
    public function transform($value): mixed
    {
        if (true === $value || BooleanType::VALUE_TRUE === (int) $value) {
            return BooleanType::VALUE_TRUE;
        }
        return BooleanType::VALUE_FALSE;
    }
    /**
     * {@inheritdoc}
     */
    public function reverseTransform($value): mixed
    {
        if (BooleanType::VALUE_TRUE === (int) $value) {
            return true;
        }
        return false;
    }
}
