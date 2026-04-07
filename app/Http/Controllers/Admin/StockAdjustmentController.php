<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class StockAdjustmentController extends Controller
{
    public function index(Product $product): View
    {
        return view('admin.stock-adjustments.index', [
            'product' => $product->load(['variants.color', 'variants.size']),
            'movements' => StockMovement::with(['variant.color', 'variant.size', 'user', 'supplier'])
                ->where('product_id', $product->id)
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create(Product $product): View
    {
        return view('admin.stock-adjustments.create', [
            'product' => $product->load(['variants.color', 'variants.size']),
            'movementTypes' => $this->movementTypes(),
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'movement_type' => ['required', 'in:manual_adjustment,purchase,return_in,damage'],
            'direction' => ['required', 'in:in,out'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'reference' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string'],
        ]);

        if ($validated['movement_type'] === 'purchase' && empty($validated['supplier_id'])) {
            return back()->withErrors([
                'supplier_id' => 'Supplier is required for purchase entries.',
            ])->withInput();
        }

        if (in_array($validated['movement_type'], ['purchase', 'return_in'], true) && $validated['direction'] === 'out') {
            return back()->withErrors([
                'direction' => 'Purchase and return-in movements must increase stock.',
            ])->withInput();
        }

        if ($validated['movement_type'] === 'damage' && $validated['direction'] === 'in') {
            return back()->withErrors([
                'direction' => 'Damage movements must reduce stock.',
            ])->withInput();
        }

        $signedQuantity = $validated['direction'] === 'out'
            ? -1 * $validated['quantity']
            : $validated['quantity'];

        $variant = null;
        $previousStock = $product->stock_quantity;

        if (($validated['product_variant_id'] ?? null) !== null) {
            $variant = ProductVariant::query()->where('product_id', $product->id)->findOrFail($validated['product_variant_id']);
            $previousStock = $variant->stock_quantity;
            $variant->update([
                'stock_quantity' => max(0, $previousStock + $signedQuantity),
            ]);
            $newStock = $variant->stock_quantity;
        } else {
            $product->update([
                'stock_quantity' => max(0, $previousStock + $signedQuantity),
            ]);
            $newStock = $product->stock_quantity;
        }

        StockMovement::create([
            'product_id' => $product->id,
            'product_variant_id' => $variant?->id,
            'user_id' => $request->user()->id,
            'supplier_id' => $validated['supplier_id'] ?? null,
            'type' => $validated['movement_type'],
            'reference' => $validated['reference'] ?? null,
            'quantity' => $signedQuantity,
            'previous_stock' => $previousStock,
            'new_stock' => $newStock,
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('admin.products.stock-adjustments.index', $product)
            ->with('success', 'Stock adjusted successfully.');
    }

    private function movementTypes(): array
    {
        return [
            'manual_adjustment' => 'Manual Adjustment',
            'purchase' => 'Purchase Entry',
            'return_in' => 'Return In',
            'damage' => 'Damage / Loss',
        ];
    }
}
