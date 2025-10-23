<?php

namespace App\Imports\Ai;

use App\Enums\Ai\AiAnalysisProblemEntityType;
use App\Enums\Ai\AiAnalysisTaskResultStatus;
use App\Models\Mongo\Ai\Analysis\AiAnalysisTaskResult;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use MongoDB\BSON\UTCDateTime;

class AiAnalysisTaskResultImport implements ToCollection, WithChunkReading, SkipsEmptyRows, WithHeadingRow
{
    public function __construct(private int $taskId, private AiAnalysisProblemEntityType $entityType)
    {
    }

    public function collection(Collection $collection)
    {
        if ($collection->isEmpty()) {
            throw ValidationException::withMessages([
                'file' => 'File import không có dữ liệu',
            ]);
        }
        $this->validateRequiredHeaders($collection->first());

        $entityType = $this->entityType;
        $now = new UTCDateTime(now());

        $insertData = $collection
            ->filter(fn($row) => !empty($row['entity_id']))
            ->map(function ($row) use ($entityType, $now) {
                $entityData = $row->except(['entity_id'])->toArray();

                return [
                    'task_id' => $this->taskId,
                    'status' => AiAnalysisTaskResultStatus::CREATED,
                    'entity_id' => $row['entity_id'],
                    'entity_type' => $entityType,
                    'entity_data' => $entityData,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })->toArray();

        AiAnalysisTaskResult::insert($insertData);
    }

    private function validateRequiredHeaders($row)
    {
        $errors = [];

        if (!$row->has('entity_id')) {
            $errors[] = 'File upload không hợp lệ. Thiếu cột bắt buộc entity_id.';
        }

        foreach ($row->keys() as $key) {
            if (is_numeric($key) || $key === null || $key === '') {
                $errors[] = "File upload không hợp lệ. Có cột header rỗng hoặc không hợp lệ (cột: {$key}).";
            }
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages([
                'file' => $errors,
            ]);
        }
    }

    public function chunkSize(): int
    {
        return config('ai_analysis.import_chunk_size');
    }

}
