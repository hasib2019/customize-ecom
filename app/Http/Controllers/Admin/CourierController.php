<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class CourierController extends Controller
{
    public function index(): View
    {
        return view('admin.couriers.index', [
            'couriers' => Courier::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.couriers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Courier::create($this->validatedData($request));

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Courier created successfully.');
    }

    public function edit(Courier $courier): View
    {
        return view('admin.couriers.edit', [
            'courier' => $courier,
        ]);
    }

    public function update(Request $request, Courier $courier): RedirectResponse
    {
        $courier->update($this->validatedData($request, $courier));

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Courier updated successfully.');
    }

    public function destroy(Courier $courier): RedirectResponse
    {
        $courier->delete();

        return redirect()
            ->route('admin.couriers.index')
            ->with('success', 'Courier deleted successfully.');
    }

    private function validatedData(Request $request, ?Courier $courier = null): array
    {
        return [
            ...$request->validate([
                'name' => ['required', 'string', 'max:255', Rule::unique('couriers', 'name')->ignore($courier?->id)],
                'contact_person' => ['nullable', 'string', 'max:255'],
                'phone' => ['nullable', 'string', 'max:50'],
                'tracking_url' => ['nullable', 'url', 'max:255'],
            ]),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
