<?php


namespace App\Infrastructure\Templating;


use App\Infrastructure\Storage\FileStorageInterface;
use mikehaertl\pdftk\Pdf;
use Ramsey\Uuid\Uuid;

class PdfTemplating implements TemplatingInterface
{

    public function __construct(
        private string $tmpDir,
        private FileStorageInterface $fileStorage,
        private TemplatingFieldProcessor $templatingFieldProcessor,
    )
    {
    }

    public function process(object $data, string $fileLocation, string $rootObject): string
    {
        $uuid = Uuid::uuid4();
        $localFilepath = $this->tmpDir . '/template_' . $uuid;
        file_put_contents(
            $localFilepath,
            $this->fileStorage->get($fileLocation)
        );

        $pdf = new Pdf($localFilepath);

        $values = $this->templatingFieldProcessor->getTemplateFields($data, $rootObject, true);
        $filteredValues = [];
        foreach ($values as $key => $value) {
            if (!is_object($value)) {
                $filteredValues[$key] = $value;
            }
        }

        $result = $pdf->fillForm($filteredValues)
            ->needAppearances()
            ->saveAs($this->tmpDir . '/template_out_' . $uuid . '.pdf');

        if (!$result) {
            return $localFilepath;
        }

        return $this->tmpDir . '/template_out_' . $uuid . '.pdf';
    }
}
