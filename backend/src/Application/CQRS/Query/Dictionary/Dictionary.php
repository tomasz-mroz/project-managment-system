<?php


namespace App\Application\Cqrs\Query\Dictionary;


use App\Application\Cqrs\QueryParams\Dictionary\DictionaryParams;
use App\Domain\Repository\DictionaryRepositoryInterface;

class Dictionary
{
    public function __construct(
        private DictionaryRepositoryInterface $dictionaryRepository
    )
    {
    }

    public function query(DictionaryParams $params): array
    {
        return $this->dictionaryRepository->findAll();
    }
}