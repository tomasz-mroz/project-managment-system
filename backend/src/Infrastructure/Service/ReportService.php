<?php


namespace App\Infrastructure\Service;


use Vtiful\Kernel\Excel;
use Vtiful\Kernel\Format;

class ReportService
{
    const COLOR_BLUE = 992326;
    const COLOR_ORANGE = 15493680;

    private array $range = [];

    public function __construct(
        private string $tmpDir,
    )
    {
        $parentRange = range('A', 'C');
        $range = range('A', 'Z');
        $this->range = $range;

        foreach ($parentRange as $parent) {
            foreach ($range as $child) {
                $this->range[] = $parent.$child;
            }
        }
    }

    public function openFile(string $filepath): Excel
    {
        $excel = new Excel(['path' => $this->tmpDir]);

        return $excel->openFile($filepath);
    }

    public function createConstMemoryWriter(string $outputPath, string $sheetName): Excel
    {
        $excel  = new Excel(['path' => dirname($outputPath)]);

        return $excel->constMemory(basename($outputPath), $sheetName);
    }

    public function writeHeader(
        Excel $excel,
        array $headerTexts,
        array $columnWidths = [],
        int $freezePane = 1,
        int $headerRow = 0,
        ?array $types = null,
    ): void
    {
        $headerRange = 'A' . $freezePane . ':'.$this->range[count($headerTexts)-1] . $freezePane;

        $excel = $excel
            ->freezePanes($freezePane, 0)
            ->autoFilter($headerRange)
        ;

        foreach ($headerTexts as $n => $headerText) {
            if (null === $types) {
                $excel->insertText($headerRow, $n, $headerText, 'String', $this->getHeaderCellStyle($excel));
            } else {
                $excel->insertText($headerRow, $n, $headerText, $types[$n], $this->getHeaderCellStyle($excel));
            }
        }

        foreach ($columnWidths as $n => $columnWidth) {
            $excel->setColumn($this->range[$n].':'.$this->range[$n], $columnWidth);
        }
    }

    public function writeRow(
        Excel $excel,
        array $data,
        int $row,
        ?array $types = null,
    ): void
    {
        foreach ($data as $n => $cellValue) {
            if ($types === null) {
                $excel->insertText($row, $n, (string) $cellValue, 'string');
            } else {
                $excel->insertText($row, $n, $cellValue, $types[$n]);
            }
        }
    }

    public function getHeaderCellStyle(Excel $excel)
    {
        $format = new Format($excel->getHandle());

        return $format
            ->background(Format::COLOR_SILVER)
            ->fontColor(self::COLOR_BLUE)
            ->bold()
            ->toResource();
    }

}
