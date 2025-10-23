<?php

namespace App\Exports;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;

abstract class BaseExportMongo implements FromQuery, WithMapping, WithEvents, ShouldQueue, ShouldAutoSize
{
    use Exportable;

    abstract protected function getFileName(): string;

    public function map($row): array
    {
        $row = $row->toArray();
        $this->buildHeaders($row);

        $headers = $this->getHeaders();

        return $this->buildRowData($headers, $row);
    }

    #Build headers
    private function buildHeaders(array $row): void
    {
        $headers = $this->getHeaders();
        if (!$headers) {
            $headers = $this->ensureDefaultHeaders($headers);
        }

        $rowHeaders = [];
        foreach ($row as $field => $value) {
            if (!is_array($value)) {
                $rowHeaders[] = $field;
                continue;
            }

            foreach ($value as $subField => $subValue) {
                $rowHeaders[] = "$field.$subField";
            }
        }

        $headerDiff = array_diff($rowHeaders, $headers);
        if ($headerDiff) {
            $headers = array_merge($headers, $headerDiff);
            $this->setHeaders($headers);
        }
    }

    protected function ensureDefaultHeaders($headers): array
    {
        return $headers;
    }

    private function getHeaders(): array
    {
        return Redis::lrange($this->getRedisKeyHeaders(), 0, -1);
    }

    private function deleteHeaders(): void
    {
        Redis::del($this->getRedisKeyHeaders());
    }

    private function setHeaders(array $headers): void
    {
        $this->deleteHeaders();
        Redis::rpush($this->getRedisKeyHeaders(), ...$headers);
        Redis::expire($this->getRedisKeyHeaders(), config('excel.exports.redis_headers_ttl'));
    }

    private function getRedisKeyHeaders()
    {
        return 'export-headers-' . Str::slug($this->getFileName());
    }

    protected function transformHeaders(array $headers): array
    {
        return $headers;
    }

    #Build row data
    private function buildRowData($headers, array $row): array
    {
        $rowData = [];

        foreach ($headers as $header) {
            if (!str_contains($header, '.')) {
                $rowData[] = $this->getFieldValue($header, $row[$header] ?? '');
                continue;
            }

            list($field, $subField) = explode('.', $header);
            $rowData[] = $this->getFieldValue($header, $row[$field][$subField] ?? '');
        }

        return $rowData;
    }

    protected function getFieldValue($header, $fieldValue): string
    {
        return is_array($fieldValue) ? json_encode($fieldValue, JSON_UNESCAPED_UNICODE) : $fieldValue;
    }

    #Events
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $headers = $this->getHeaders();
                if (!$headers) {
                    return;
                }

                $headers = $this->transformHeaders($headers);

                $sheet = $event->sheet->getDelegate();
                $sheet->insertNewRowBefore(1);
                $sheet->fromArray($headers);

                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A1:{$highestColumn}1")->getFont()->setBold(true);
                if ($highestRow > 1) {
                    $sheet->getStyle("A2:$highestColumn$highestRow")->getAlignment()->setWrapText(true);
                }

                $this->deleteHeaders();
            },
        ];
    }
}
