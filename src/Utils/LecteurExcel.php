<?php

namespace App\Utils;

interface LecteurExcel
{
    public function getLignes(string $filepath): iterable;
}
