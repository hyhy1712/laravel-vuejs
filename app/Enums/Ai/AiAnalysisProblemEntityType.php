<?php

namespace App\Enums\Ai;

enum AiAnalysisProblemEntityType: string
{
    case DEAL = 'deal';
    case LEAD = 'lead';
    case CONTACT = 'contact';
}
