<?php

namespace App\Http\Controllers\Ai;

use App\Http\Controllers\Controller;
use App\Services\Ai\AiManager;
use App\DTOs\AdAnalyticsDTO;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\AiInsight;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use League\CommonMark\CommonMarkConverter;
use League\Commonmark\GithubFlavoredMarkdownConverter;

/**
 * Senior Elite: Invocable Controller para Responsabilidad Única.
 */
class AnalyzeController extends Controller
{
    public function __construct(
        protected AiManager $aiManager
    ) {}


    /**
     * Maneja la petición de análisis estratégico.
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Validation of the stats array to ensure the AI processes structured data.
        $validated = $request->validate([
            'stats' => 'required|array',
            'stats.revenue' => 'required',
            'stats.spend' => 'required',
            'stats.roas' => 'nullable',
        ]);

        try {
            // Metrics are wrapped into a DTO to maintain strict typing throughout the flow.
            // Use the static factory method instead of the constructor
            $dto = AdAnalyticsDTO::fromRequest($validated['stats']);

            // Execution of the strategic insight request through the orchestrator.
            $result = $this->aiManager->getStrategicInsight($dto);

            // Persistence of the insight to prevent data loss on page refresh.
            AiInsight::create([
                'user_id' => Auth::id() ?? 1,
                'content' => $result['text'],
                'driver' => $result['driver'],
                'metrics_snapshot' => $validated['stats'],
            ]);

            // Return of the insight and driver name to update the UI badge in real-time.
            return response()->json([
                'insight' => $result['text'],
                'driver' => $result['driver'],
                'status' => 'success'
            ]);
        } catch (\Exception $e) {
            // Error logging and 503 response to trigger the UI failover state in the frontend.
            \Log::error("Critical failure in the AI Pipeline: " . $e->getMessage());

            return response()->json([
                'message' => 'The AI consultants are currently offline.',
                'status' => 'error'
            ], 503);
        }
    }

    /**
     * Retrieval of the last 5 strategic insights for the authenticated user.
     * This provides the 'memory' feature for the dashboard.
     */
    public function history(): JsonResponse
    {
        // I am fetching the latest records to populate the history sidebar/list.
        $history = AiInsight::where('user_id', Auth::id() ?? 1)
            ->latest()
            ->limit(5)
            ->get();

        return response()->json($history);
    }

    /**
     * Generation of a professional PDF report for a specific strategic insight.
     * I am using the DomPDF facade to render a dedicated Blade view into a document.
     */
    public function exportPdf($id)
    {
        $insight = AiInsight::where('user_id', Auth::id() ?? 1)->findOrFail($id);

        // I am initializing the Markdown converter with GitHub Flavored settings (tables, task lists, etc.)
        // $converter = new GithubFlavoredMarkdownConverter([
        //     'html_input' => 'strip',
        //     'allow_unsafe_links' => false,
        // ]);

        $converter = new CommonMarkConverter([
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        // I am transforming the raw Markdown content into clean HTML for the PDF
        $formattedContent = (string) $converter->convert($insight->content);
        $pdf = Pdf::loadView('emails.ai.strategy-report', [
            'insight' => $insight,
            'content' => $formattedContent // Passing the parsed HTML
        ]);

        return $pdf->download("Strategy_Report_{$insight->id}.pdf");
    }
}
