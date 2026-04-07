<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $invoice->invoice_number }}</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 0; background: #f5f5f5; color: #111827; }
            .page { max-width: 900px; margin: 40px auto; background: #ffffff; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
            .header, .meta, .totals, .footer { display: flex; justify-content: space-between; gap: 24px; }
            .header h1, .header h2, .section-title { margin: 0 0 8px; }
            .muted { color: #6b7280; }
            table { width: 100%; border-collapse: collapse; margin-top: 24px; }
            th, td { border-bottom: 1px solid #e5e7eb; padding: 12px 8px; text-align: left; }
            .totals { margin-top: 24px; }
            .totals .card, .meta .card { flex: 1; }
            .actions { max-width: 900px; margin: 24px auto 0; display: flex; gap: 12px; }
            .button { background: #4f46e5; color: white; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-size: 14px; }
            @media print {
                body { background: #ffffff; }
                .page { margin: 0; box-shadow: none; max-width: none; }
                .actions { display: none; }
            }
        </style>
    </head>
    <body>
        @if (! $exportMode)
            <div class="actions">
                <a href="{{ route('admin.invoices.show', $invoice) }}" class="button">Back to Invoice</a>
                <a href="javascript:window.print()" class="button">Print Invoice</a>
                <a href="{{ route('admin.invoices.export', $invoice) }}" class="button">Export HTML</a>
            </div>
        @endif

        <div class="page">
            <div class="header">
                <div>
                    <h1>{{ $websiteSetting?->site_name ?: 'SuperFirst Ecommerce' }}</h1>
                    <div class="muted">{{ $websiteSetting?->site_tagline ?: 'Invoice Document' }}</div>
                    @if ($websiteSetting?->address)
                        <div class="muted" style="margin-top: 8px;">{{ $websiteSetting->address }}</div>
                    @endif
                    @if ($websiteSetting?->support_email || $websiteSetting?->support_phone)
                        <div class="muted" style="margin-top: 8px;">
                            {{ $websiteSetting?->support_email ?? '' }}
                            @if ($websiteSetting?->support_email && $websiteSetting?->support_phone)
                                |
                            @endif
                            {{ $websiteSetting?->support_phone ?? '' }}
                        </div>
                    @endif
                </div>
                <div style="text-align: right;">
                    <h2>Invoice</h2>
                    <div><strong>{{ $invoice->invoice_number }}</strong></div>
                    <div class="muted">Issued: {{ $invoice->issued_at?->format('Y-m-d H:i') }}</div>
                    <div class="muted">Due: {{ $invoice->due_at?->format('Y-m-d H:i') ?? 'N/A' }}</div>
                    <div class="muted">Status: {{ ucfirst($invoice->status) }}</div>
                </div>
            </div>

            <div class="meta" style="margin-top: 32px;">
                <div class="card">
                    <div class="section-title">Billed To</div>
                    <div>{{ $invoice->order->customer_name }}</div>
                    <div class="muted">{{ $invoice->order->customer_email ?? 'N/A' }}</div>
                    <div class="muted">{{ $invoice->order->customer_phone ?? 'N/A' }}</div>
                    <div class="muted">{{ $invoice->order->shipping_address ?? 'N/A' }}</div>
                </div>
                <div class="card" style="text-align: right;">
                    <div class="section-title">Order Reference</div>
                    <div>{{ $invoice->order->order_number }}</div>
                    <div class="muted">Payment: {{ ucfirst($invoice->order->payment_status) }}</div>
                    <div class="muted">Delivery: {{ ucfirst(str_replace('_', ' ', $invoice->order->delivery_status ?? 'pending')) }}</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Line Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->sku }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td>{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <div class="card">
                    <div class="section-title">Notes</div>
                    <div class="muted">{{ $invoice->notes ?: 'No invoice notes.' }}</div>
                </div>
                <div class="card" style="text-align: right;">
                    <div><strong>Subtotal:</strong> {{ number_format((float) $invoice->order->subtotal, 2) }}</div>
                    <div><strong>Discount:</strong> {{ number_format((float) $invoice->order->discount_amount, 2) }}</div>
                    <div><strong>Shipping:</strong> {{ number_format((float) $invoice->order->shipping_amount, 2) }}</div>
                    <div style="margin-top: 8px; font-size: 20px;"><strong>Total:</strong> {{ number_format((float) $invoice->total_amount, 2) }}</div>
                </div>
            </div>

            <div class="footer muted" style="margin-top: 32px;">
                <div>{{ $websiteSetting?->site_name ?: 'SuperFirst Ecommerce' }}</div>
                <div>{{ $websiteSetting?->currency_code ?: 'BDT' }} {{ $websiteSetting?->currency_symbol ?: 'Tk' }}</div>
            </div>
        </div>
    </body>
</html>
