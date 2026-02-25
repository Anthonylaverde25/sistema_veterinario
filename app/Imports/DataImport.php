<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DataImport implements ToArray, WithHeadingRow
{
    /**
    * @param array $array
    */
    public function array(array $array)
    {
        return $array;
    }
}
