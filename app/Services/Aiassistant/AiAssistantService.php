<?php

namespace App\Services\AiAssistant;

use Illuminate\Support\Facades\Log;
use Throwable;

class AiAssistantService
{
    public function __construct(
        private StockAnalysisService $stockAnalysisService,
        private OrderAnalysisService $orderAnalysisService,
        private PurchaseSuggestionService $purchaseSuggestionService,
        private ProductionSuggestionService $productionSuggestionService,
        private IntentDetectorService $intentDetector,
        private PromptBuilderService $promptBuilder,
        private ResponseFormatterService $responseFormatter,
        private AIService $aiService,
    ) {
    }

    /**
     * Devuelve el contexto completo o el de un módulo específico.
     */
    public function getBusinessContext(?string $module = null): array
    {
        $modules = [];

        if ($module === null || $module === 'general') {
            $modules = [
                'stock' => $this->stockAnalysisService->analyze(),
                'orders' => $this->orderAnalysisService->analyze(),
                'purchases' => $this->purchaseSuggestionService->analyze(),
                'production' => $this->productionSuggestionService->analyze(),
            ];
        } else {
            $moduleData = match ($module) {
                'stock' => $this->stockAnalysisService->analyze(),
                'orders' => $this->orderAnalysisService->analyze(),
                'purchases' => $this->purchaseSuggestionService->analyze(),
                'production' => $this->productionSuggestionService->analyze(),
                default => null,
            };

            if ($moduleData !== null) {
                $modules[$module] = $moduleData;
            }
        }

        return [
            'generated_at' => now()->toDateTimeString(),
            'modules' => $modules,
        ];
    }

    /**
     * Datos resumidos para el dashboard.
     */
    public function getDashboardData(): array
    {
        return [
            'stock' => $this->stockAnalysisService->getSummary(),
            'orders' => $this->orderAnalysisService->getSummary(),
            'purchases' => $this->purchaseSuggestionService->getSummary(),
            'production' => $this->productionSuggestionService->getSummary(),
        ];
    }

    /**
     * Obtiene únicamente el análisis de un módulo.
     */
    public function getModule(string $module): array
    {
        return match ($module) {
            'stock' => $this->stockAnalysisService->analyze(),
            'orders' => $this->orderAnalysisService->analyze(),
            'purchases' => $this->purchaseSuggestionService->analyze(),
            'production' => $this->productionSuggestionService->analyze(),
            default => [
                'error' => 'Módulo no encontrado.',
                'available_modules' => [
                    'stock',
                    'orders',
                    'purchases',
                    'production',
                ],
            ],
        };
    }

    /**
     * Punto de entrada del chatbot.
     */
    public function ask(
        string $question,
        string $format = 'markdown'
    ): array {
        try {
            // 1. Validar el formato solicitado.
            $allowedFormats = [
                'html',
                'markdown',
                'json',
                'cli',
            ];

            if (!in_array($format, $allowedFormats, true)) {
                $format = 'markdown';
            }

            // 2. Detectar la intención.
            $intent = $this->intentDetector->detect($question);

            // 3. Resolver el módulo relacionado con la consulta.
            $module = $this->resolveModule($intent);

            // 4. Obtener solamente el contexto necesario.
            $context = $this->getBusinessContext($module);

            // 5. Construir el prompt con el contexto real.
            $prompt = $this->promptBuilder->build(
                $question,
                $context,
                $intent
            );

            // 6. Consultar al proveedor de IA.
            $aiResponse = $this->aiService->generate($prompt);

            // 7. Formatear la respuesta.
            $formattedResponse = $this->responseFormatter->format([
                'response' => $aiResponse,
            ], $format);

            return [
                'question' => $question,
                'intent' => $intent,
                'module' => $module,
                'response' => $formattedResponse,
                'format' => $format,
            ];

        } catch (Throwable $e) {
            Log::error('Error al procesar la consulta del asistente IA.', [
                'question' => $question,
                'exception' => $e->getMessage(),
            ]);

            return [
                'error' => 'No se pudo procesar tu consulta en este momento. Intentá nuevamente.',
                'question' => $question,
            ];
        }
    }

    /**
     * Construye un prompt para una consulta sin llamar al modelo.
     */
    public function buildPrompt(string $question): string
    {
        $intent = $this->intentDetector->detect($question);

        $module = $this->resolveModule($intent);

        $context = $this->getBusinessContext($module);

        return $this->promptBuilder->build(
            $question,
            $context,
            $intent
        );
    }

    /**
     * Determina qué módulo debe consultarse.
     */
    private function resolveModule(array $intent): string
    {
        $availableModules = [
            'stock',
            'orders',
            'purchases',
            'production',
        ];

        $module = $intent['module']
            ?? $intent['primary_intent']
            ?? 'general';

        if (in_array($module, $availableModules, true)) {
            return $module;
        }

        return 'general';
    }
}
