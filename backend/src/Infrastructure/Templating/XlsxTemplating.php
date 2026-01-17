<?php


namespace App\Infrastructure\Templating;


use App\Infrastructure\Storage\FileStorageInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Ramsey\Uuid\Uuid;

class XlsxTemplating implements TemplatingInterface
{
    private array $templateParsedFields;

    public function __construct(
        private string $tmpDir,
        private FileStorageInterface $fileStorage,
        private TemplatingFieldProcessor $templatingFieldProcessor,
    )
    {
    }

    public function process(
        object $data,
        string $fileLocation,
        string $rootObject
    ): string {
        $localFilepath = $this->tmpDir . '/template_' . Uuid::uuid4();
        file_put_contents(
            $localFilepath,
            $this->fileStorage->get($fileLocation)
        );

        $xlsxFile = IOFactory::load($localFilepath);

        $values = $this->templatingFieldProcessor->getTemplateFields($data, $rootObject);
        $filteredValues = [];
        foreach ($values as $key => $value) {
            if (!is_object($value)) {
                $filteredValues[$key] = $value;
            }
        }
        $templateData = $filteredValues;
        $this->parseFields($templateData);
        $templateKeys = array_keys($this->templateParsedFields);

        foreach ($xlsxFile->getWorksheetIterator() as $worksheet) {
            foreach ($worksheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(true);
                foreach ($cellIterator as $cell) {
                    if (in_array(trim($cell->getValue()), $templateKeys, true)) {
                        $cell->setValue($this->templateParsedFields[trim($cell->getValue())]);
                    }
                }
            }
        }

        $writer = IOFactory::createWriter($xlsxFile, "Xlsx");
        $writer->save($localFilepath);

        return $localFilepath;
    }

    private function parseFields(array $templateData): void
    {
        foreach ($templateData as $key => $value) {
            $this->templateParsedFields['${' . $key . '}'] = $value;
        }
    }
}
