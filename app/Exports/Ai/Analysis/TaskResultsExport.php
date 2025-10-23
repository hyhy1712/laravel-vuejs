<?php

namespace App\Exports\Ai\Analysis;

use App\Exports\BaseExportMongo;
use App\Repositories\Ai\Analysis\AiAnalysisTaskRepository;
use App\Services\Ai\Analysis\AiAnalysisTaskResultService;

class TaskResultsExport extends BaseExportMongo
{
    const HEADER_TASK_NAME = 'Tên tác vụ';
    const HEADER_PROBLEM_NAME = 'Bài toán';
    const HEADER_ENTITY_DATA_CALL_LOGS = 'entity_data.call_logs';

    private $aiAnalysisTask;

    public function __construct(private int $taskId, private string $fileName)
    {
        $this->aiAnalysisTask = app(AiAnalysisTaskRepository::class)->find($this->taskId);
    }

    protected function getFileName(): string
    {
        return $this->fileName;
    }

    public function query()
    {
        return app(AiAnalysisTaskResultService::class)->getList(['task_id' => $this->taskId], getBuilder: true);
    }

    protected function ensureDefaultHeaders($headers): array
    {
        return [
            self::HEADER_TASK_NAME,
            self::HEADER_PROBLEM_NAME
        ];
    }

    protected function getFieldValue($header, $fieldValue): string
    {
        return match ($header) {
            self::HEADER_TASK_NAME => $this->aiAnalysisTask->name ?? '',
            self::HEADER_PROBLEM_NAME => $this->aiAnalysisTask->problem->name ?? '',
            self::HEADER_ENTITY_DATA_CALL_LOGS => (function () use ($header, $fieldValue) {
                if (!is_array($fieldValue)) {
                    return parent::getFieldValue($header, $fieldValue);
                }

                $urls = array_column($fieldValue, 'url');

                return implode(PHP_EOL, $urls);
            })(),
            default => parent::getFieldValue($header, $fieldValue)
        };
    }
}
