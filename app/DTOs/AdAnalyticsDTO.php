<?php

namespace App\DTOs;

/**
 * Senior Elite: Strict Typing & Data Integrity
 */
class AdAnalyticsDTO
{
    public function __construct(
        public readonly float $totalRevenue,
        public readonly float $totalSpend,
        public readonly float $avgRoas,
        public readonly array $rawStats // Por si necesitamos los arrays originales
    ) {}

    public static function fromRequest(array $data): self
    {
        // Summing the arrays for revenue and spend.
        $revenue = is_array($data['revenue']) ? array_sum($data['revenue']) : floatval($data['revenue']);
        $spend = is_array($data['spend']) ? array_sum($data['spend']) : floatval($data['spend']);

        // I calculate the ROAS internally if the provided one is null or zero.
        $roas = ($data['roas'] && !is_array($data['roas']))
            ? floatval($data['roas'])
            : ($spend > 0 ? $revenue / $spend : 0);

        return new self(
            totalRevenue: $revenue,
            totalSpend: $spend,
            avgRoas: $roas,
            rawStats: $data
        );
    }

    public function getCacheKey(): string
    {
        // Fase 2: Idempotencia - Generamos un hash único basado en los valores
        return 'ai_insight_' . md5($this->totalRevenue . $this->totalSpend . $this->avgRoas);
    }
}
