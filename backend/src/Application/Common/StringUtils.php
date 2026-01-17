<?php

namespace App\Application\Common;

trait StringUtils
{

    public function cleanNumber(?string $input): ?string
    {
        if (null === $input) {
            return null;
        }

        return preg_replace('/[^0-9]+/', '', $input);
    }
}
