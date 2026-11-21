<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($request->filled('product_id'), function ($query) use ($request) {
                $query->where('product_id', $request->product_id);
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->latest('movement_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.stock.index', [
            'movements' => $movements,
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.stock.create', [
            'products' => Product::orderBy('name')->get()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_cost' => 'nullable|numeric|min:0',
            'reference' => 'nullable|string|max:120',
            'note' => 'nullable|string',
            'movement_at' => 'nullable|date',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = $validated['quantity'];

            $product->increment('stock', $quantity);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => 'IN',
                'quantity' => $quantity,
                'unit_cost' => $validated['unit_cost'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'note' => $validated['note'] ?? null,
                'movement_at' => $validated['movement_at'] ?? now(),
            ]);
        });

        return redirect()
            ->route('admin.stock.index')
            ->with('success', 'Barang masuk berhasil dicatat.');
    }
}