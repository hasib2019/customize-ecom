<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $ordersQuery = Order::query();
        $movementsQuery = StockMovement::query();

        if ($startDate) {
            $ordersQuery->whereDate('created_at', '>=', $startDate);
            $movementsQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $ordersQuery->whereDate('created_at', '<=', $endDate);
            $movementsQuery->whereDate('created_at', '<=', $endDate);
        }

        $orders = (clone $ordersQuery)->get();
        $purchaseMovements = (clone $movementsQuery)->where('type', 'purchase')->get();
        $saleMovements = (clone $movementsQuery)->where('type', 'order_sale')->get();

        return view('admin.reports.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalOrders' => $orders->count(),
            'paidRevenue' => $orders->where('payment_status', 'paid')->sum('total_amount'),
            'pendingOrders' => $orders->where('status', 'pending')->count(),
            'deliveredOrders' => $orders->where('delivery_status', 'delivered')->count(),
            'productCount' => Product::count(),
            'variantCount' => ProductVariant::count(),
            'supplierCount' => Supplier::count(),
            'purchaseQuantity' => $purchaseMovements->sum('quantity'),
            'soldQuantity' => abs($saleMovements->sum('quantity')),
            'recentOrders' => (clone $ordersQuery)->latest()->take(5)->get(),
            'lowStockProducts' => Product::where('track_inventory', true)->where('stock_quantity', '<=', 5)->orderBy('stock_quantity')->take(5)->get(),
        ]);
    }
}
