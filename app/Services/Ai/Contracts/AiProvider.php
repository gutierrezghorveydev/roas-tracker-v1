<?php

namespace App\Services\Ai\Contracts;

use App\DTOs\AdAnalyticsDTO;

interface AiProvider
{
    public function analyze(AdAnalyticsDTO $dto): string;
}