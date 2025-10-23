<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Row;

abstract class BaseImportRow extends BaseImport implements OnEachRow
{
    abstract protected function handleRow(array $row);

    public function onRow(Row $row)
    {
        $this->row = $row->toArray();
        return $this->handleRow($this->row);
    }
}
