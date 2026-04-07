<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class InvoiceController extends Controller
{
    public function index(): View
    {
        return view('admin.invoices.index', [
            'invoices' => Invoice::with('order')->latest()->paginate(10),
        ]);
    }

    public function generate(Order $order): RedirectResponse
    {
        if ($order->invoice) {
            return redirect()
                ->route('admin.invoices.show', $order->invoice)
                ->with('success', 'Invoice already exists for this order.');
        }

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-'.Str::upper(Str::random(8)),
            'status' => $order->payment_status === 'paid' ? 'paid' : 'issued',
            'total_amount' => $order->total_amount,
            'issued_at' => now(),
            'due_at' => Carbon::now()->addDays(7),
            'notes' => 'Generated from order '.$order->order_number,
        ]);

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice generated successfully.');
    }

    public function show(Invoice $invoice): View
    {
        return view('admin.invoices.show', [
            ...$this->invoiceViewData($invoice),
        ]);
    }

    public function print(Invoice $invoice): View
    {
        return view('admin.invoices.print', [
            ...$this->invoiceViewData($invoice),
            'exportMode' => false,
        ]);
    }

    public function export(Invoice $invoice): Response
    {
        return response()
            ->view('admin.invoices.print', [
                ...$this->invoiceViewData($invoice),
                'exportMode' => true,
            ])
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="'.$invoice->invoice_number.'.html"');
    }

    public function updateStatus(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['issued', 'paid', 'cancelled'])],
            'due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $invoice->update($validated);

        if ($validated['status'] === 'paid') {
            $invoice->order->update(['payment_status' => 'paid']);
        }

        return redirect()
            ->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice updated successfully.');
    }

    private function invoiceViewData(Invoice $invoice): array
    {
        return [
            'invoice' => $invoice->load(['order.items', 'order.user']),
            'websiteSetting' => WebsiteSetting::query()->first(),
        ];
    }
}
