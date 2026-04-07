<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class SupplierAnalyticsController extends Controller
{
    public function index(): View
    {
        $supplierStats = Supplier::query()
            ->leftJoin('stock_movements', function ($join) {
                $join->on('suppliers.id', '=', 'stock_movements.supplier_id')
                    ->where('stock_movements.type', '=', 'purchase');
            })
            ->leftJoin('products', 'products.id', '=', 'stock_movements.product_id')
            ->select(
                'suppliers.id',
                'suppliers.name',
                'suppliers.contact_person',
                'suppliers.phone',
                'suppliers.email',
                'suppliers.is_active',
                DB::raw('COUNT(stock_movements.id) as purchase_count'),
                DB::raw('COALESCE(SUM(stock_movements.quantity), 0) as total_quantity'),
                DB::raw('COALESCE(SUM(products.cost_price * stock_movements.quantity), 0) as estimated_cost'),
                DB::raw('MAX(stock_movements.created_at) as latest_purchase_at')
            )
            ->groupBy(
                'suppliers.id',
                'suppliers.name',
                'suppliers.contact_person',
                'suppliers.phone',
                'suppliers.email',
                'suppliers.is_active'
            )
            ->orderByDesc(DB::raw('COALESCE(SUM(products.cost_price * stock_movements.quantity), 0)'))
            ->get();

        return view('admin.suppliers.analytics', [
            'supplierStats' => $supplierStats,
            'supplierCount' => $supplierStats->count(),
            'activeSupplierCount' => $supplierStats->where('is_active', true)->count(),
            'totalPurchaseQty' => $supplierStats->sum('total_quantity'),
            'totalEstimatedCost' => $supplierStats->sum('estimated_cost'),
        ]);
    }
}
