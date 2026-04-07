<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AttributeValueController extends Controller
{
    public function index(): View
    {
        return view('admin.attribute-values.index', [
            'attributeValues' => AttributeValue::with('attribute')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.attribute-values.create', [
            'attributeValue' => new AttributeValue(),
            'attributes' => Attribute::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        AttributeValue::create($this->validatedData($request));

        return redirect()
            ->route('admin.attribute-values.index')
            ->with('success', 'Attribute value created successfully.');
    }

    public function edit(AttributeValue $attributeValue): View
    {
        return view('admin.attribute-values.edit', [
            'attributeValue' => $attributeValue,
            'attributes' => Attribute::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, AttributeValue $attributeValue): RedirectResponse
    {
        $attributeValue->update($this->validatedData($request, $attributeValue));

        return redirect()
            ->route('admin.attribute-values.index')
            ->with('success', 'Attribute value updated successfully.');
    }

    public function destroy(AttributeValue $attributeValue): RedirectResponse
    {
        $attributeValue->delete();

        return redirect()
            ->route('admin.attribute-values.index')
            ->with('success', 'Attribute value deleted successfully.');
    }

    private function validatedData(Request $request, ?AttributeValue $attributeValue = null): array
    {
        $validated = $request->validate([
            'attribute_id' => ['required', 'exists:attributes,id'],
            'name' => ['required', 'string', 'max:255'],
            'value' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        validator($validated, [
            'name' => [Rule::unique('attribute_values', 'name')
                ->where(fn ($query) => $query->where('attribute_id', $validated['attribute_id']))
                ->ignore($attributeValue?->id)],
            'slug' => [Rule::unique('attribute_values', 'slug')
                ->where(fn ($query) => $query->where('attribute_id', $validated['attribute_id']))
                ->ignore($attributeValue?->id)],
        ])->validate();

        return $validated;
    }
}
