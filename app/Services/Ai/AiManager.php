<?php

namespace App\Services\Ai;

use App\DTOs\AdAnalyticsDTO;
use App\Services\Ai\Drivers\GeminiProvider;
use App\Services\Ai\Drivers\GroqProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class AiManager
{
    public function __construct(
        protected GeminiProvider $gemini,
        protected GroqProvider $groq
    ) {}

    public function getStrategicInsight(AdAnalyticsDTO $dto): array
    {
        // Determinamos el idioma para la IA
        $locale = App::getLocale();
        $language = ($locale === 'es') ? 'Spanish' : 'English';

        try {
            // Intento 1: Gemini
            return [
                'text' => $this->gemini->analyze($dto, $language),
                'driver' => 'Gemini 1.5 Flash'
            ];
        } catch (\Exception $e) {
            Log::warning("AI Failover: Gemini failed. Switching to Groq. Error: " . $e->getMessage());

            try {
                // Intento 2: Groq (Fallback)
                return [
                    'text' => $this->groq->analyze($dto, $language),
                    'driver' => 'Groq (Llama 3)'
                ];
            } catch (\Exception $e2) {
                Log::error("AI Critical Blackout: Both providers failed.");

                return [
                    'text' => $locale === 'es' 
                        ? "⚠️ El análisis estratégico no está disponible actualmente." 
                        : "⚠️ Strategic analysis is currently unavailable.",
                    'driver' => 'None (Error)'
                ];
            }
        }
    }
}