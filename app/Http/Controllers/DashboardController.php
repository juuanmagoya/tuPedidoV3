<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'period' => [
                'nullable',
                Rule::in(['today', '7', '30', 'month', 'prev', 'custom']),
            ],
            'from' => [
                'nullable',
                'required_with:to',
                'date',
            ],
            'to' => [
                'nullable',
                'required_with:from',
                'date',
                'after_or_equal:from',
            ],
            'group_by' => [
                'nullable',
                Rule::in(['day', 'month']),
            ],
            'payment_method' => [
                'nullable',
                'string',
                'max:50',
            ],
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
            'purchase_status' => [
                'nullable',
                'string',
                'max:50',
            ],
            'production_status' => [
                'nullable',
                Rule::in([
                    'draft',
                    'confirmed',
                    'cancelled',
                ]),
            ],
            'supplier_id' => [
                'nullable',
                'integer',
                'exists:suppliers,id',
            ],
            'category_id' => [
                'nullable',
                'integer',
                'exists:categories,id',
            ],
            'type' => [
                'nullable',
                Rule::in(['product', 'input']),
            ],
        ]);

        $dashboard = $this->dashboardService->getDashboard($filters);

        return view('dashboard', compact('dashboard'));
    }
}
