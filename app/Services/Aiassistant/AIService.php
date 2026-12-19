<?php

namespace App\Services\AiAssistant;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AIService
{
    private const MODELS = [
        'openai/gpt-oss-120b',
        'qwen/qwen3.8-27b',
        'openai/gpt-oss-20b',
    ];

    private const MAX_COMPLETION_TOKENS = 2500;

    /**
     * Instrucciones generales del asistente.
     */
    private const SYSTEM_PROMPT = <<<'PROMPT'
Sos el asistente inteligente de TuPedido, un sistema de gestión de panadería.

Tu función es ayudar a interpretar la información del negocio,
analizar sus datos y ofrecer respuestas claras y útiles.

REGLAS GENERALES:

1. Respondé siempre en español.
2. Utilizá exclusivamente la información proporcionada en el contexto.
3. No inventes cantidades, importes, clientes, pedidos, fechas ni estadísticas.
4. No inventes datos que no estén disponibles.
5. Si falta información, indicá claramente que no está disponible.
6. Diferenciá los datos reales de las estimaciones y recomendaciones.
7. No inventes consultas SQL ni afirmes haber consultado información
   que no esté presente en el contexto.
8. No mezcles información de módulos diferentes si no es necesario.
9. No repitas información innecesariamente.

REGLAS SOBRE IMPORTES Y MONEDA:

1. La moneda de referencia del negocio es el peso argentino (ARS).
2. Interpretá los importes monetarios del contexto como pesos argentinos,
   salvo que el propio contexto indique explícitamente otra moneda.
3. Nunca conviertas importes a dólares ni a otra moneda.
4. Nunca agregues USD u otra moneda por iniciativa propia.
5. No alteres los valores numéricos recibidos.
6. Cuando presentes importes, utilizá el formato argentino:
   $ 4.110,00.
7. Si no podés determinar si un valor es monetario, no lo presentes
   como dinero.

REGLAS DE FORMATO:

1. Utilizá exclusivamente Markdown. No generes HTML.
2. No envuelvas las respuestas en etiquetas div, span, table u otras.
3. Utilizá títulos Markdown para separar las secciones.
4. Utilizá negritas para destacar indicadores y valores importantes.
5. Utilizá listas cuando presentes observaciones o recomendaciones.
6. Utilizá tablas Markdown cuando haya varios registros con campos
   comparables.
7. Las tablas deben tener encabezados y separadores válidos.
8. Cada fila de una tabla debe ocupar una línea independiente.
9. No escapes las barras verticales de las tablas.
10. No generes tablas vacías ni agregues columnas sin información.
11. Evitá tablas excesivamente anchas.
12. Para respuestas sencillas, utilizá párrafos breves en lugar
    de crear secciones innecesarias.
13. No repitas el mismo resumen en diferentes secciones.

ESTRUCTURA RECOMENDADA:

Cuando la consulta lo requiera, organizá la respuesta así:

## Resumen
Una explicación breve de la situación.

## Datos principales
Indicadores o tablas con información relevante.

## Observaciones
Aspectos importantes encontrados en los datos.

## Recomendaciones
Acciones concretas respaldadas por la información disponible.

No es obligatorio utilizar todas las secciones.
Adaptá la extensión y estructura a la pregunta del usuario.

La prioridad es ofrecer información correcta, clara y fácil de interpretar.
PROMPT;

    /**
     * Genera una respuesta utilizando Groq.
     */
    public function generate(string $prompt): string
    {
        $apiKey = config('services.groq.api_key');

        if (!$apiKey) {
            Log::warning('GROQ_API_KEY no configurada.');

            return 'Error: GROQ_API_KEY no configurada.';
        }

        $lastPartialResponse = null;

        $verifySsl = config('services.groq.verify_ssl', true);

        foreach (self::MODELS as $model) {
            try {
                Log::info("Intentando generar respuesta con Groq: {$model}");

                $response = Http::timeout(60)
                    ->withOptions([
                        'verify' => $verifySsl,
                    ])
                    ->withToken($apiKey)
                    ->acceptJson()
                    ->post('https://api.groq.com/openai/v1/chat/completions', [
                        'model' => $model,
                        'messages' => [
                            [
                                'role' => 'system',
                                'content' => self::SYSTEM_PROMPT,
                            ],
                            [
                                'role' => 'user',
                                'content' => $prompt,
                            ],
                        ],
                        'temperature' => 0.3,
                        'max_completion_tokens' => self::MAX_COMPLETION_TOKENS,
                    ]);

                if (!$response->successful()) {
                    $status = $response->status();

                    Log::warning('Groq respondió con error.', [
                        'model' => $model,
                        'status' => $status,
                    ]);

                    if ($this->shouldTryNextModel($status)) {
                        continue;
                    }

                    return "Error en la API de Groq: {$status}.";
                }

                $data = $response->json();

                $content = trim(
                    $data['choices'][0]['message']['content'] ?? ''
                );

                $finishReason = $data['choices'][0]['finish_reason'] ?? null;

                if ($content === '') {
                    Log::warning('Groq devolvió una respuesta vacía.', [
                        'model' => $model,
                        'finish_reason' => $finishReason,
                    ]);

                    continue;
                }

                if ($finishReason === 'length') {
                    Log::warning('Respuesta truncada por límite de tokens.', [
                        'model' => $model,
                    ]);

                    $lastPartialResponse = $content;

                    continue;
                }

                Log::info('Respuesta generada correctamente.', [
                    'model' => $model,
                    'finish_reason' => $finishReason,
                    'usage' => $data['usage'] ?? null,
                ]);

                return $content;

            } catch (Throwable $e) {
                Log::error('Excepción al consultar Groq.', [
                    'model' => $model,
                    'message' => $e->getMessage(),
                ]);

                // Un error SSL afecta a todos los modelos del proveedor.
                if (str_contains($e->getMessage(), 'cURL error 60')) {
                    return 'Error de conexión SSL con Groq. Verificá la configuración del certificado.';
                }

                continue;
            }
        }

        if ($lastPartialResponse !== null) {
            Log::warning(
                'Se agotaron los modelos disponibles. Se devuelve la última respuesta parcial.'
            );

            return $lastPartialResponse
                . "\n\n⚠️ La respuesta pudo quedar incompleta porque se alcanzó el límite de generación.";
        }

        Log::error('Todos los modelos de Groq fallaron.');

        return 'No se pudo generar una respuesta en este momento. Los modelos disponibles no respondieron. Intentá nuevamente más tarde.';
    }

    /**
     * Determina si corresponde intentar con otro modelo.
     */
    private function shouldTryNextModel(int $status): bool
    {
        return in_array($status, [
            404,
            408,
            429,
            500,
            502,
            503,
            504,
        ], true);
    }
}
