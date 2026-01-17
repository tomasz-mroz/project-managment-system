<?php

namespace App\Application\CQRS\Command\Login;

class Login
{
    public function __construct(
        public readonly string $email,
        public readonly string $password
    ) {}
}
