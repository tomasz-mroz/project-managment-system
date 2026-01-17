<?php


namespace App\Application\CQRS;


use Ramsey\Uuid\UuidInterface;
use Symfony\Component\Uid\Uuid;

interface UuidResource
{

    public function getUuid(): Uuid;
}
