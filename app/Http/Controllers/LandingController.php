<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));
        $category = $request->get('category');

        $publicStatuses = [
            Product::STATUS_ACTIVE,
            Product::STATUS_PROMOTION,
            Product::STATUS_FEATURED,
            Product::STATUS_OUT_OF_STOCK,
        ];

        $products = Product::query()
            ->whereIn('status', $publicStatuses)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->with('category')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $featured = Product::query()
            ->where('status', Product::STATUS_FEATURED)
            ->with('category')
            ->orderBy('name')
            ->take(4)
            ->get();

        $promotions = Product::query()
            ->where('status', Product::STATUS_PROMOTION)
            ->with('category')
            ->orderBy('name')
            ->take(4)
            ->get();

        $categories = Category::query()
            ->whereHas('products', function ($query) use ($publicStatuses) {
                $query->whereIn('status', $publicStatuses);
            })
            ->orderBy('name')
            ->get();

        return view('welcome', compact(
            'products',
            'featured',
            'promotions',
            'categories'
        ));
    }
}
