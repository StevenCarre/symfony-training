<?php

namespace App\Utils;

class LecteurExcelInMemory implements LecteurExcel
{

    public function getLignes(string $filepath): iterable
    {
        yield [
            "Durand",
            "Bernard",
            "bernard@gmail.com",
            "Optimist loisir"
        ];
    }
}
