<?php

namespace App\Infrastructure\Exception;


use Exception;
class AccountAlreadyExistsException extends Exception
{
    protected int $statusCode;

    public function __construct(string $message = "Konto z tym adresem email już istnieje", int $statusCode = 400)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
