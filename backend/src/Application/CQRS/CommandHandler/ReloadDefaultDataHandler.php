<?php


namespace App\Application\CQRS\CommandHandler;


use App\Application\Cqrs\Command\ReloadDefaultData;
use App\Application\Cqrs\CommandHandlerInterface;
use App\Domain\Entity\Dictionary;
use App\Domain\Exception\EntityNotFoundException;
use App\Domain\PersistenceInterface;
use App\Domain\Repository\DictionaryRepositoryInterface;
use League\Csv\Reader;
use Symfony\Component\Yaml\Yaml;

class ReloadDefaultDataHandler implements CommandHandlerInterface
{

    public function __construct(
        private string $configDataDir,
        private DictionaryRepositoryInterface $dictionaryRepository,
        private PersistenceInterface $persistence,
    )
    {
    }

    public function __invoke(ReloadDefaultData $command)
    {
        $this->loadDict();
    }

    private function loadDict(): void
    {
        $this->dictionaryRepository->setAllAsDeleted();
        $data = Yaml::parseFile($this->configDataDir . '/dictionary.yaml');

        foreach ($data['dictionary'] as $type => $items) {
            foreach ($items as $item) {
                try {
                    $dict = $this->dictionaryRepository->findOne(
                        type: $type,
                        key: $item['key'],
                    );
                } catch (EntityNotFoundException) {
                    $dict = new Dictionary();

                    $dict->setType($type);
                    $dict->setKey($item['key']);
                }

                $dict->setName($item['name']);
                $dict->setColor($item['color'] ?? null);
                $this->persistence->persist($dict);
                $this->persistence->flush();
            }
        }
    }
}
