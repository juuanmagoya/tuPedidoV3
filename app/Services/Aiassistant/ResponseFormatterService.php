<?php

namespace App\Services\AiAssistant;

class ResponseFormatterService
{
    /**
     * Formatea la respuesta según el formato solicitado.
     *
     * Para el chatbot, el frontend se encarga de renderizar Markdown.
     * Por eso no debemos transformar ni envolver el contenido.
     */
    public function format(array $response, string $format = 'markdown'): string
    {
        return match ($format) {
            'html' => $this->formatForHtml($response),
            'markdown' => $this->formatForMarkdown($response),
            'json' => $this->formatForJson($response),
            'cli' => $this->formatForCli($response),
            default => $this->formatForMarkdown($response),
        };
    }

    /**
     * Obtiene el contenido de la respuesta.
     */
    private function getResponseContent(array $response): ?string
    {
        if (isset($response['error'])) {
            return null;
        }

        if (!isset($response['response'])) {
            return null;
        }

        $content = trim((string) $response['response']);

        return $content !== '' ? $content : null;
    }

    /**
     * Devuelve el contenido original para el renderizador del frontend.
     *
     * No escapamos HTML, no usamos nl2br y no agregamos contenedores.
     */
    private function formatForHtml(array $response): string
    {
        return $this->formatForMarkdown($response);
    }

    /**
     * Devuelve Markdown limpio.
     */
    private function formatForMarkdown(array $response): string
    {
        if (isset($response['error'])) {
            return "❌ **Error:** " . $response['error'];
        }

        $content = $this->getResponseContent($response);

        if ($content === null) {
            return 'No se recibió una respuesta válida del asistente.';
        }

        return $content;
    }

    /**
     * Formatea para JSON.
     */
    private function formatForJson(array $response): string
    {
        return json_encode(
            $response,
            JSON_PRETTY_PRINT
                | JSON_UNESCAPED_UNICODE
                | JSON_UNESCAPED_SLASHES
        ) ?: '{}';
    }

    /**
     * Formatea para CLI.
     */
    private function formatForCli(array $response): string
    {
        if (isset($response['error'])) {
            return "ERROR: " . $response['error'];
        }

        $content = $this->getResponseContent($response);

        if ($content === null) {
            return 'No se recibió una respuesta válida del asistente.';
        }

        return "Asistente:\n" . $content;
    }
}
