<?php

namespace App\Utils;


use OpenSpout\Common\Entity\Cell;
use OpenSpout\Reader\XLSX\Reader;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias(LecteurExcel::class)]
class LecteurExcelOpenSpout implements LecteurExcel
{

    public function getLignes(string $filepath): iterable
    {
        $reader = new Reader();
        $reader->open($filepath);

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $index => $row) {
                $cells = $row->getCells();
                if ($index > 1) {
                    yield array_map(function (Cell $cell) {
                        return $cell->getValue();
                    }, $cells);
                }
            }
        }

        $reader->close();

    }
}
