<?php

namespace App\Helpers;

use App\Jobs\DataTransfer\NotifyFileExported;
use App\Jobs\DataTransfer\NotifyFileImported;
use Illuminate\Support\Facades\Storage;

class ExcelHelper
{
    public static function exportQueue($classExport, $params, $prefixFileName, $extension = 'xlsx', $injectFileName = false)
    {
        $fileName = generateFileNameExport($prefixFileName, $extension);
        $filePath = "exports/$fileName";

        if (!is_array($params)) {
            $params = (array)$params;
        }

        if ($injectFileName) {
            $params[] = $fileName;
        }

        (new $classExport(...$params))
            ->queue($filePath, 'public')
            ->chain([
                (new NotifyFileExported($fileName, Storage::url($filePath), auth()->id()))
            ])
            ->allOnQueue('exports');

        return [
            'file_name' => $fileName,
            'file_path' => Storage::url($filePath)
        ];
    }

    public static function importQueue($classImport, $fileName, $path)
    {
        (new $classImport($fileName))
            ->queue($path)
            ->chain([
                (new NotifyFileImported($fileName, auth()->id()))
            ])
            ->allOnQueue('imports');

        return [
            'file_name' => $fileName,
            'file_path' => Storage::url($path)
        ];
    }
}
