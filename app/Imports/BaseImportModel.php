<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;

abstract class BaseImportModel extends BaseImport implements ToModel
{
    abstract protected function handleModel(array $row);

    public function model(array $row)
    {
        try {
            $this->row = $row;
            return $this->handleModel($row);
        } catch (\Throwable $e) {
            $this->onError($e);
        }
        return null;
    }
}
