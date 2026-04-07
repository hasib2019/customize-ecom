<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        return view('admin.orders.index', [
            'orders' => Order::with('items')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.orders.create', [
            'products' => Product::with(['activeVariants'])->where('is_active', true)->orderBy('name')->get(),
            'statuses' => $this->statuses(),
            'paymentStatuses' => $this->paymentStatuses(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $items = collect($request->input('items', []))
            ->filter(fn ($item) => ! empty($item['product_id']))
            ->values()
            ->all();

        $request->merge(['items' => $items]);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'shipping_address' => ['nullable', 'string'],
            'discount_amount' => ['nullable', 'numeric', 'min:0'],
            'shipping_amount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['required', Rule::in(array_keys($this->paymentStatuses()))],
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $discountAmount = (float) ($validated['discount_amount'] ?? 0);
        $shippingAmount = (float) ($validated['shipping_amount'] ?? 0);

        DB::transaction(function () use ($request, $validated, $discountAmount, $shippingAmount) {
            $subtotal = collect($validated['items'])->sum(fn ($item) => $item['quantity'] * $item['unit_price']);
            $totalAmount = max(0, $subtotal - $discountAmount + $shippingAmount);

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'ORD-'.Str::upper(Str::random(8)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'] ?? null,
                'shipping_address' => $validated['shipping_address'] ?? null,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'total_amount' => $totalAmount,
                'payment_status' => $validated['payment_status'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $variant = null;

                if (! empty($item['product_variant_id'])) {
                    $variant = ProductVariant::query()
                        ->where('product_id', $product->id)
                        ->findOrFail($item['product_variant_id']);
                }

                $sku = $variant?->sku ?? $product->sku;
                $productName = $variant?->name ? $product->name.' - '.$variant->name : $product->name;
                $lineTotal = $item['quantity'] * $item['unit_price'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'product_name' => $productName,
                    'sku' => $sku,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $lineTotal,
                ]);

                if ($variant) {
                    $previousStock = $variant->stock_quantity;
                    $variant->update([
                        'stock_quantity' => max(0, $variant->stock_quantity - $item['quantity']),
                    ]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'product_variant_id' => $variant->id,
                        'user_id' => $request->user()->id,
                        'type' => 'order_sale',
                        'quantity' => -1 * $item['quantity'],
                        'previous_stock' => $previousStock,
                        'new_stock' => $variant->stock_quantity,
                        'note' => 'Stock reduced from admin order creation: '.$order->order_number,
                    ]);
                } else {
                    $previousStock = $product->stock_quantity;
                    $product->update([
                        'stock_quantity' => max(0, $product->stock_quantity - $item['quantity']),
                    ]);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => $request->user()->id,
                        'type' => 'order_sale',
                        'quantity' => -1 * $item['quantity'],
                        'previous_stock' => $previousStock,
                        'new_stock' => $product->stock_quantity,
                        'note' => 'Stock reduced from admin order creation: '.$order->order_number,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order created successfully.');
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items.product', 'items.variant', 'user', 'courier', 'invoice']),
            'couriers' => Courier::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys($this->statuses()))],
            'payment_status' => ['required', Rule::in(array_keys($this->paymentStatuses()))],
        ]);

        $order->update($validated);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }

    public function updateDelivery(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'courier_id' => ['nullable', 'exists:couriers,id'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'delivery_status' => ['required', Rule::in(['pending', 'assigned', 'in_transit', 'delivered', 'returned'])],
            'shipped_at' => ['nullable', 'date'],
            'delivered_at' => ['nullable', 'date'],
        ]);

        $order->update($validated);

        if ($validated['delivery_status'] === 'delivered') {
            $order->update([
                'status' => 'delivered',
                'delivered_at' => $validated['delivered_at'] ?? now(),
            ]);
        }

        if ($validated['delivery_status'] === 'in_transit') {
            $order->update([
                'status' => 'shipped',
                'shipped_at' => $validated['shipped_at'] ?? now(),
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Delivery details updated successfully.');
    }

    private function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
        ];
    }

    private function paymentStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'failed' => 'Failed',
            'refunded' => 'Refunded',
        ];
    }
}
