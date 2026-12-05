<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        $signed = StockMovement::signedQuantity($data['type'], $data['quantity']);

        if ($data['type'] === StockMovement::TYPE_OUT
            && $product->currentStock() + $signed < 0) {
            return back()->withErrors(['quantity' => 'Not enough stock for this withdrawal.']);
        }

        $product->movements()->create([
            'type' => $data['type'],
            'quantity' => $signed,
            'note' => $data['note'] ?? null,
        ]);

        return redirect()->route('products.index')->with('success', 'Stock updated.');
    }
}
