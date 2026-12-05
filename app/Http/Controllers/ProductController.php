<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->withSum('movements as stock', 'quantity')
            ->orderBy('name')
            ->paginate(20);

        $lowStock = Product::withSum('movements as stock', 'quantity')
            ->get()
            ->filter(fn (Product $p) => (int) $p->stock <= $p->reorder_level)
            ->count();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'lowStockCount' => $lowStock,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Product::create([
            'sku' => strtoupper($data['sku']),
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'unit_price_cents' => (int) round($data['unit_price'] * 100),
            'reorder_level' => $data['reorder_level'],
        ]);

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }
}
