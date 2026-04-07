<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ColorController extends Controller
{
    public function index(): View
    {
        return view('admin.colors.index', [
            'colors' => Color::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.colors.create', [
            'color' => new Color(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Color::create($this->validatedData($request));

        return redirect()
            ->route('admin.colors.index')
            ->with('success', 'Color created successfully.');
    }

    public function edit(Color $color): View
    {
        return view('admin.colors.edit', [
            'color' => $color,
        ]);
    }

    public function update(Request $request, Color $color): RedirectResponse
    {
        $color->update($this->validatedData($request, $color));

        return redirect()
            ->route('admin.colors.index')
            ->with('success', 'Color updated successfully.');
    }

    public function destroy(Color $color): RedirectResponse
    {
        $color->delete();

        return redirect()
            ->route('admin.colors.index')
            ->with('success', 'Color deleted successfully.');
    }

    private function validatedData(Request $request, ?Color $color = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('colors', 'name')->ignore($color?->id)],
            'hex_code' => ['nullable', 'regex:/^#(?:[0-9a-fA-F]{6})$/', Rule::unique('colors', 'hex_code')->ignore($color?->id)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
