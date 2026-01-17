<?php


namespace App\Infrastructure\Templating;


use App\Domain\Entity\Template;
use App\Infrastructure\Exception\InvalidArgumentException;
use Symfony\Component\Yaml\Yaml;

class Templating
{
    private array $config;

    public function __construct(
        private PdfTemplating $pdfTemplating,
        private XlsxTemplating $xlsxTemplating,
        private string $configDataDir,
    )
    {
        $this->config = Yaml::parseFile($this->configDataDir . '/templating.yaml');
    }

    /**
     * @throws InvalidArgumentException
     */
    public function template(object $data, Template $template): string
    {
        $pathParts = pathinfo($template->getName());

        $rootObject = false;
        foreach ($this->config['config']['types'] as $type) {
            if ($type['dictKey'] === $template->getType()->getKey()) {
                $rootObject = $type['fieldsConfig'];
            }
        }

        if (false === $rootObject) {
            throw new InvalidArgumentException();
        }

        return match (strtolower($pathParts['extension'])) {
            'docx' => $this->docxTemplating->process($data, $template->getFileLocation(), $rootObject),
            'xlsx' => $this->xlsxTemplating->process($data, $template->getFileLocation(), $rootObject),
            'pdf' => $this->pdfTemplating->process($data, $template->getFileLocation(), $rootObject),
            default => throw new InvalidArgumentException(),
        };
    }
}
