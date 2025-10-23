<?php

namespace App\Imports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

abstract class BaseImport implements WithHeadingRow, ShouldQueue, SkipsEmptyRows, WithChunkReading, SkipsOnError
{
    use Importable;

    protected $row;

    public function onError(\Throwable $e)
    {
//        \Log::info($this->row);
//       TODO $this->row, xử lý để trả về file các dòng lỗi
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
