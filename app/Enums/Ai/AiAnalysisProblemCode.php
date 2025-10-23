<?php

namespace App\Enums\Ai;

enum AiAnalysisProblemCode: string
{
    case CUSTOMER_PERSONA_L5_L6 = 'customer_persona_l5_l6';
    case QC_SALE_BOOK = 'qc_sale_book';
    case AI_QC_TELEMARKETING = 'ai_qc_telemarketing';
}
