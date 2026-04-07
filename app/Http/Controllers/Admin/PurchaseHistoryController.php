<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PurchaseHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $supplierId = $request->integer('supplier_id') ?: null;

        $baseQuery = StockMovement::query()
            ->with(['product', 'variant', 'supplier', 'user'])
            ->where('type', 'purchase');

        if ($supplierId) {
            $baseQuery->where('supplier_id', $supplierId);
        }

        $purchaseEntries = (clone $baseQuery)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $allEntries = (clone $baseQuery)->get();

        return view('admin.purchases.index', [
            'purchaseEntries' => $purchaseEntries,
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'selectedSupplierId' => $supplierId,
            'totalEntries' => $allEntries->count(),
            'totalQuantity' => $allEntries->sum('quantity'),
            'estimatedCost' => $allEntries->sum(fn ($movement) => (float) $movement->product->cost_price * $movement->quantity),
            'activeSuppliers' => $allEntries->pluck('supplier_id')->filter()->unique()->count(),
        ]);
    }
}
