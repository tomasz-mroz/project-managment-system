<?php


namespace App\Application\CQRS;


class Paginator
{
    public function getOffset(int $page, int $pageSize): int
    {
        return $page * $pageSize - $pageSize;
    }
}
