<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SizeController extends Controller
{
    public function index(): View
    {
        return view('admin.sizes.index', [
            'sizes' => Size::orderBy('sort_order')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.sizes.create', [
            'size' => new Size(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Size::create($this->validatedData($request));

        return redirect()
            ->route('admin.sizes.index')
            ->with('success', 'Size created successfully.');
    }

    public function edit(Size $size): View
    {
        return view('admin.sizes.edit', [
            'size' => $size,
        ]);
    }

    public function update(Request $request, Size $size): RedirectResponse
    {
        $size->update($this->validatedData($request, $size));

        return redirect()
            ->route('admin.sizes.index')
            ->with('success', 'Size updated successfully.');
    }

    public function destroy(Size $size): RedirectResponse
    {
        $size->delete();

        return redirect()
            ->route('admin.sizes.index')
            ->with('success', 'Size deleted successfully.');
    }

    private function validatedData(Request $request, ?Size $size = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('sizes', 'name')->ignore($size?->id)],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('sizes', 'code')->ignore($size?->id)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
