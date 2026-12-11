<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\DashboardService;
use App\Services\Dashboard\ReportPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService,
        private ReportPdfService $reportPdfService
    ) {
    }

    /**
     * Genera el PDF del panel general.
     */
    public function panel(Request $request)
    {
        $filters = $this->validateFilters($request);

        $reportData = $this->dashboardService->getDashboard($filters);

        return $this->generarPdf(
            title: 'Panel general',
            reportName: 'panel',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de ventas.
     */
    public function ventas(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);

        $reportData = $this->dashboardService->getSalesReport($filters);

        return $this->generarPdf(
            title: 'Reporte de ventas',
            reportName: 'ventas',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de pedidos por estado.
     */
    public function pedidosPorEstado(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'order_status' => [
                'nullable',
                Rule::in([
                    'received',
                    'preparing',
                    'on_the_way',
                    'delivered',
                    'canceled',
                ]),
            ],
        ]);

        $reportData = $this->dashboardService->getOrdersByStatusReport($filters);

        return $this->generarPdf(
            title: 'Pedidos por estado',
            reportName: 'pedidos-por-estado',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de productos más vendidos.
     */
    public function productosMasVendidos(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        $reportData = $this->dashboardService->getTopProductsReport($filters);

        return $this->generarPdf(
            title: 'Productos más vendidos',
            reportName: 'productos-mas-vendidos',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de compras por proveedor.
     */
    public function comprasPorProveedor(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'purchase_status' => [
                'nullable',
                'string',
                'max:50',
            ],
            'supplier_id' => [
                'nullable',
                'integer',
                'exists:suppliers,id',
            ],
        ]);

        $reportData = $this->dashboardService->getPurchasesBySupplierReport($filters);

        return $this->generarPdf(
            title: 'Compras por proveedor',
            reportName: 'compras-por-proveedor',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de producción.
     */
    public function produccion(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'production_status' => [
                'nullable',
                Rule::in([
                    'draft',
                    'confirmed',
                    'cancelled',
                ]),
            ],
        ]);

        $reportData = $this->dashboardService->getProductionReport($filters);

        return $this->generarPdf(
            title: 'Reporte de producción',
            reportName: 'produccion',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de rentabilidad.
     */
    public function rentabilidad(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        $reportData = $this->dashboardService->getProfitabilityReport($filters);

        return $this->generarPdf(
            title: 'Reporte de rentabilidad',
            reportName: 'rentabilidad',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Genera el PDF del reporte de stock crítico.
     */
    public function stockCritico(Request $request)
    {
        $filters = $this->validateFilters($request, [
            'type' => [
                'nullable',
                Rule::in([
                    'product',
                    'input',
                ]),
            ],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
        ]);

        $reportData = $this->dashboardService->getCriticalStockReport($filters);

        return $this->generarPdf(
            title: 'Reporte de stock crítico',
            reportName: 'stock-critico',
            filters: $filters,
            reportData: $reportData,
            orientation: 'landscape'
        );
    }

    /**
     * Valida los filtros comunes y los específicos de cada reporte.
     */
    private function validateFilters(
        Request $request,
        array $additionalRules = []
    ): array {
        $rules = array_merge(
            $this->periodRules(),
            $additionalRules
        );

        $filters = $request->validate($rules);

        return $this->normalizePeriodFilters($filters);
    }

    /**
     * Reglas de validación para los períodos.
     */
    private function periodRules(): array
    {
        return [
            'period' => [
                'nullable',
                Rule::in([
                    'today',
                    '7',
                    '30',
                    'month',
                    'prev',
                    'custom',
                ]),
            ],
            'from' => [
                'nullable',
                'required_if:period,custom',
                'required_with:to',
                'date',
            ],
            'to' => [
                'nullable',
                'required_if:period,custom',
                'required_with:from',
                'date',
                'after_or_equal:from',
            ],
        ];
    }

    /**
     * Normaliza los filtros antes de enviarlos al DashboardService.
     *
     * El período personalizado se representa mediante from y to.
     */
    private function normalizePeriodFilters(array $filters): array
    {
        if (($filters['period'] ?? null) === 'custom') {
            unset($filters['period']);
        }

        return $filters;
    }

    /**
     * Prepara los datos comunes y genera la descarga del PDF.
     *
     * La consulta y los cálculos de cada reporte se realizan
     * previamente desde DashboardService.
     */
    private function generarPdf(
        string $title,
        string $reportName,
        array $filters,
        array $reportData,
        string $orientation = 'portrait'
    ) {
        $generatedAt = now();

        $viewData = [
            'title' => $title,
            'reportName' => $reportName,
            'generatedAt' => $generatedAt,
            'generatedBy' => Auth::user() ?? 'Usuario',
            'filters' => $filters,
            'reportData' => $reportData,
        ];

        $filename = Str::slug($reportName)
            . '-'
            . $generatedAt->format('Y-m-d_H-i')
            . '.pdf';

        return $this->reportPdfService->download(
            'reports.pdf',
            $viewData,
            $filename,
            $orientation
        );
    }
}
