<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AttributeController extends Controller
{
    public function index(): View
    {
        return view('admin.attributes.index', [
            'attributes' => Attribute::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.attributes.create', [
            'attribute' => new Attribute(),
            'types' => $this->types(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Attribute::create($this->validatedData($request));

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute created successfully.');
    }

    public function edit(Attribute $attribute): View
    {
        return view('admin.attributes.edit', [
            'attribute' => $attribute,
            'types' => $this->types(),
        ]);
    }

    public function update(Request $request, Attribute $attribute): RedirectResponse
    {
        $attribute->update($this->validatedData($request, $attribute));

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute updated successfully.');
    }

    public function destroy(Attribute $attribute): RedirectResponse
    {
        $attribute->delete();

        return redirect()
            ->route('admin.attributes.index')
            ->with('success', 'Attribute deleted successfully.');
    }

    private function validatedData(Request $request, ?Attribute $attribute = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('attributes', 'name')->ignore($attribute?->id)],
            'type' => ['required', Rule::in(array_keys($this->types()))],
            'description' => ['nullable', 'string'],
            'is_variant' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_variant'] = $request->boolean('is_variant');
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function types(): array
    {
        return [
            'select' => 'Select',
            'color' => 'Color',
            'text' => 'Text',
            'number' => 'Number',
        ];
    }
}
