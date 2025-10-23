<?php

namespace App\Services\Ai\Analysis\Processor;

use App\Enums\Ai\AiAnalysisProblemCode;

class AiAnalysisProcessorServiceFactory
{
    public function make(AiAnalysisProblemCode $code): AiAnalysisProcessorServiceInterface
    {
        return match ($code) {
            AiAnalysisProblemCode::CUSTOMER_PERSONA_L5_L6 => app(CustomerPersonaL5L6Processor::class),
            AiAnalysisProblemCode::QC_SALE_BOOK => app(QcSaleBookProcessor::class),
            AiAnalysisProblemCode::AI_QC_TELEMARKETING => app(AiQcTelemarketing::class)
        };
    }
}
