<?php

namespace App\Services\Ai\Drivers;

use App\Services\Ai\Contracts\AiProvider;
use App\DTOs\AdAnalyticsDTO;
use Illuminate\Support\Facades\Http;

class GroqProvider implements AiProvider
{
    public function analyze(AdAnalyticsDTO $dto, string $language = 'English'): string
    {
        $key = config('services.ai.groq.key');
        $model = config('services.ai.groq.model');

        $response = Http::withToken($key)
            ->timeout(15)
            ->post("https://api.groq.com/openai/v1/chat/completions", [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => "You are a World-Class Performance Marketing Architect. Your goal is to provide deep, surgical-level strategic insights. Language: {$language}."
                    ],
                    [
                        'role' => 'user', 
                        'content' => $this->buildTechnicalPrompt($dto)
                    ]
                ],
                'temperature' => 0.6 // Un poco más de creatividad para el análisis estratégico
            ]);

        if (!$response->successful()) {
            throw new \Exception("Groq API Error: " . $response->body());
        }

        return $response->json('choices.0.message.content');
    }

    /**
     * Construye un prompt técnico de alta densidad para evitar respuestas genéricas.
     */
    private function buildTechnicalPrompt(AdAnalyticsDTO $dto): string
    {
        $roas = round($dto->avgRoas, 2);
        $revenue = number_format($dto->totalRevenue, 2);

        return <<<PROMPT
CRITICAL PERFORMANCE DATA:
- Average ROAS: {$roas}x
- Total Revenue: $ {$revenue}

TASK:
Identify and develop exactly 2 HIGH-SUBSTANCE, advanced growth levers based on these metrics.

STRICT GUIDELINES:
1. NO GENERIC ADVICE: Do not suggest "improving creatives" or "checking audiences" without a technical "why".
2. FRAMEWORK: For each tactic, use a "Technical Friction vs. Strategic Pivot" structure.
3. TERMINOLOGY: Use advanced concepts such as 'CBO/ABO Liquidity', 'Incremental ROAS', 'Conversion API Signal Loss', or 'Auction Overlap'.
4. NO GREETINGS: Skip introductions and go straight to the executive-level analysis.
5. FORMAT: Use professional Markdown with H3 (###) headers and bold keywords.
PROMPT;
    }
}