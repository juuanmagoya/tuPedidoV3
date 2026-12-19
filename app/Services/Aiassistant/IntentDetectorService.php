<?php

namespace App\Services\AiAssistant;

use Illuminate\Support\Str;

class IntentDetectorService
{
    /**
     * Intenciones y palabras clave asociadas a cada módulo.
     *
     * Se utilizan palabras sin acentos porque la pregunta
     * se normaliza antes de realizar las coincidencias.
     */
    private const INTENTS = [
        'stock' => [
            'keywords' => [
                'stock',
                'inventario',
                'insumo',
                'insumos',
                'almacen',
                'bodega',
                'existencia',
                'existencias',
                'materia prima',
                'materias primas',
                'bajo stock',
                'sin stock',
                'stock minimo',
                'faltante',
                'faltantes',
            ],
            'module' => 'stock',
        ],

        'orders' => [
            'keywords' => [
                'pedido',
                'pedidos',
                'orden',
                'ordenes',
                'venta',
                'ventas',
                'cliente',
                'clientes',
                'factura',
                'facturas',
                'entrega',
                'entregas',
            ],
            'module' => 'orders',
        ],

        'purchases' => [
            'keywords' => [
                'compra',
                'compras',
                'proveedor',
                'proveedores',
                'suministro',
                'suministros',
                'adquisicion',
                'adquisiciones',
                'orden de compra',
                'comprar',
                'reponer',
                'reabastecer',
            ],
            'module' => 'purchases',
        ],

        'production' => [
            'keywords' => [
                'produccion',
                'fabricacion',
                'fabricar',
                'elaborar',
                'elaboracion',
                'producir',
                'preparar',
                'hornear',
                'amasado',
                'produccion diaria',
                'plan de produccion',
            ],
            'module' => 'production',
        ],

        'financial' => [
            'keywords' => [
                'ganancia',
                'ganancias',
                'perdida',
                'perdidas',
                'balance',
                'finanza',
                'finanzas',
                'dinero',
                'ingreso',
                'ingresos',
                'gasto',
                'gastos',
                'rentabilidad',
                'costo',
                'costos',
                'facturacion',
                'facturacion mensual',
            ],
            'module' => 'financial',
        ],

        'general' => [
            'keywords' => [
                'resumen',
                'general',
                'todo',
                'global',
                'estado general',
                'situacion del negocio',
                'panorama del negocio',
            ],
            'module' => 'general',
        ],
    ];

    /**
     * Detecta las intenciones presentes en la pregunta.
     *
     * Puede detectar más de una intención en una misma consulta.
     */
    public function detect(string $question): array
    {
        $questionNormalized = $this->normalizeText($question);

        $detectedIntents = [];

        foreach (self::INTENTS as $intent => $config) {
            $matchedKeywords = [];

            foreach ($config['keywords'] as $keyword) {
                if ($this->containsKeyword($questionNormalized, $keyword)) {
                    $matchedKeywords[] = $keyword;
                }
            }

            if (empty($matchedKeywords)) {
                continue;
            }

            $detectedIntents[] = [
                'intent' => $intent,
                'module' => $config['module'],
                'confidence' => $this->calculateConfidence($matchedKeywords),
                'matched_keywords' => $matchedKeywords,
            ];
        }

        if (empty($detectedIntents)) {
            return [
                'primary_intent' => 'general',
                'module' => 'general',
                'confidence' => 0.5,
                'all_intents' => [],
            ];
        }

        usort($detectedIntents, function ($a, $b) {
            return $b['confidence'] <=> $a['confidence'];
        });

        $primaryIntent = $detectedIntents[0];

        return [
            'primary_intent' => $primaryIntent['intent'],
            'module' => $primaryIntent['module'],
            'confidence' => $primaryIntent['confidence'],
            'all_intents' => $detectedIntents,
        ];
    }

    /**
     * Calcula una confianza heurística según las coincidencias.
     *
     * No representa una probabilidad real.
     */
    private function calculateConfidence(array $matchedKeywords): float
    {
        $matches = count($matchedKeywords);

        $confidence = 0.55 + (($matches - 1) * 0.12);

        return round(min($confidence, 0.95), 2);
    }

    /**
     * Comprueba una palabra o expresión sin aceptar
     * coincidencias dentro de otras palabras.
     */
    private function containsKeyword(
        string $question,
        string $keyword
    ): bool {
        $pattern = '/(?<![a-z0-9])'
            . preg_quote($keyword, '/')
            . '(?![a-z0-9])/';

        return preg_match($pattern, $question) === 1;
    }

    /**
     * Extrae entidades relevantes de la pregunta.
     */
    public function extractEntities(string $question): array
    {
        $questionNormalized = $this->normalizeText($question);

        $entities = [];

        // Extraer números.
        preg_match_all(
            '/(?<![a-z0-9])\d+(?:[.,]\d+)?(?![a-z0-9])/',
            $questionNormalized,
            $numbers
        );

        if (!empty($numbers[0])) {
            $entities['numbers'] = array_map(
                fn ($number) => $this->normalizeNumber($number),
                $numbers[0]
            );
        }

        // Extraer cantidades acompañadas de unidades.
        $quantities = $this->extractQuantities($questionNormalized);

        if (!empty($quantities)) {
            $entities['quantities'] = $quantities;
        }

        // Extraer referencias temporales.
        $dateRange = $this->extractDateRange($questionNormalized);

        if ($dateRange !== null) {
            $entities['date_range'] = $dateRange;
        }

        // Extraer tipos de productos mencionados.
        $products = $this->extractProducts($questionNormalized);

        if (!empty($products)) {
            $entities['products'] = $products;
        }

        // Detectar estados mencionados.
        $statuses = $this->extractStatuses($questionNormalized);

        if (!empty($statuses)) {
            $entities['statuses'] = $statuses;
        }

        return $entities;
    }

    /**
     * Normaliza el texto para facilitar las coincidencias.
     */
    private function normalizeText(string $text): string
    {
        return trim(
            preg_replace(
                '/\s+/',
                ' ',
                Str::ascii(mb_strtolower($text, 'UTF-8'))
            )
        );
    }

    /**
     * Convierte números con coma decimal a valores numéricos.
     */
    private function normalizeNumber(string $number): int|float
    {
        $number = str_replace(',', '.', $number);

        if (str_contains($number, '.')) {
            return (float) $number;
        }

        return (int) $number;
    }

    /**
     * Extrae cantidades y sus unidades.
     */
    private function extractQuantities(string $question): array
    {
        $units = [
            'kg',
            'kilo',
            'kilos',
            'gramo',
            'gramos',
            'gr',
            'g',
            'litro',
            'litros',
            'lt',
            'l',
            'unidad',
            'unidades',
            'u',
            'docena',
            'docenas',
            'bolsa',
            'bolsas',
            'paquete',
            'paquetes',
        ];

        $unitPattern = implode('|', array_map(
            fn ($unit) => preg_quote($unit, '/'),
            $units
        ));

        preg_match_all(
            '/(?<![a-z0-9])(\d+(?:[.,]\d+)?)\s*('
                . $unitPattern
                . ')(?![a-z0-9])/',
            $question,
            $matches,
            PREG_SET_ORDER
        );

        $quantities = [];

        foreach ($matches as $match) {
            $quantities[] = [
                'value' => $this->normalizeNumber($match[1]),
                'unit' => $match[2],
            ];
        }

        return $quantities;
    }

    /**
     * Extrae rangos de fechas.
     */
    private function extractDateRange(string $question): ?array
    {
        $today = now()->startOfDay();

        $ranges = [
            'ultimos 30 dias' => [
                'start' => $today->copy()->subDays(29),
                'end' => $today->copy(),
            ],

            'ultimos 7 dias' => [
                'start' => $today->copy()->subDays(6),
                'end' => $today->copy(),
            ],

            'semana pasada' => [
                'start' => $today->copy()->subWeek()->startOfWeek(),
                'end' => $today->copy()->subWeek()->endOfWeek(),
            ],

            'esta semana' => [
                'start' => $today->copy()->startOfWeek(),
                'end' => $today->copy()->endOfWeek(),
            ],

            'mes pasado' => [
                'start' => $today->copy()->subMonth()->startOfMonth(),
                'end' => $today->copy()->subMonth()->endOfMonth(),
            ],

            'este mes' => [
                'start' => $today->copy()->startOfMonth(),
                'end' => $today->copy()->endOfMonth(),
            ],

            'ayer' => [
                'start' => $today->copy()->subDay(),
                'end' => $today->copy()->subDay(),
            ],

            'hoy' => [
                'start' => $today->copy(),
                'end' => $today->copy(),
            ],
        ];

        foreach ($ranges as $expression => $range) {
            if (!str_contains($question, $expression)) {
                continue;
            }

            return [
                'label' => $expression,
                'start_date' => $range['start']->toDateString(),
                'end_date' => $range['end']->toDateString(),
            ];
        }

        return null;
    }

    /**
     * Extrae tipos de productos conocidos.
     *
     * No intenta adivinar nombres de productos que no estén
     * en esta lista.
     */
    private function extractProducts(string $question): array
    {
        $productKeywords = [
            'pan',
            'pan lactal',
            'pan frances',
            'medialuna',
            'medialunas',
            'factura',
            'facturas',
            'pastel',
            'pasteles',
            'torta',
            'tortas',
            'galleta',
            'galletas',
            'bollo',
            'bollos',
            'budin',
            'budines',
            'bizcocho',
            'bizcochos',
            'alfajor',
            'alfajores',
        ];

        $products = [];

        foreach ($productKeywords as $product) {
            if ($this->containsKeyword($question, $product)) {
                $products[] = $product;
            }
        }

        return array_values(array_unique($products));
    }

    /**
     * Detecta estados mencionados en la consulta.
     */
    private function extractStatuses(string $question): array
    {
        $statusKeywords = [
            'pendiente',
            'pendientes',
            'aprobado',
            'aprobados',
            'en transito',
            'cancelado',
            'cancelados',
            'entregado',
            'entregados',
            'completado',
            'completados',
            'activo',
            'activos',
            'inactivo',
            'inactivos',
        ];

        $statuses = [];

        foreach ($statusKeywords as $status) {
            if ($this->containsKeyword($question, $status)) {
                $statuses[] = $status;
            }
        }

        return array_values(array_unique($statuses));
    }
}
