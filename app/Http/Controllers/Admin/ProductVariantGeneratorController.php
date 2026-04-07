<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class ProductVariantGeneratorController extends Controller
{
    public function create(Product $product): View
    {
        return view('admin.product-variants.generate', [
            'product' => $product,
            'variantAttributes' => Attribute::query()
                ->with(['values' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
                ->where('is_variant', true)
                ->where('is_active', true)
                ->orderBy('name')
                ->get()
                ->filter(fn ($attribute) => $attribute->values->isNotEmpty()),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'attribute_values' => ['required', 'array'],
        ]);

        $groupedValueIds = collect($request->input('attribute_values', []))
            ->map(fn ($values) => collect($values)->filter()->map(fn ($id) => (int) $id)->values())
            ->filter(fn (Collection $values) => $values->isNotEmpty())
            ->values();

        if ($groupedValueIds->isEmpty()) {
            return back()->withErrors([
                'attribute_values' => 'Select at least one value from one or more attributes.',
            ])->withInput();
        }

        $attributeValueMap = AttributeValue::query()
            ->with('attribute')
            ->whereIn('id', $groupedValueIds->flatten()->all())
            ->get()
            ->keyBy('id');

        $combinations = $this->cartesianProduct($groupedValueIds->all());

        $existingSignatures = $product->variants()
            ->with('attributeValues:id')
            ->get()
            ->mapWithKeys(fn ($variant) => [
                $variant->attributeValues->pluck('id')->sort()->values()->join('-') => true,
            ]);

        $created = 0;
        $skipped = 0;
        $markDefault = $product->variants()->where('is_default', true)->doesntExist();

        foreach ($combinations as $combo) {
            $signature = collect($combo)->sort()->values()->join('-');

            if ($existingSignatures->has($signature)) {
                $skipped++;
                continue;
            }

            $values = collect($combo)->map(fn ($id) => $attributeValueMap[$id])->values();
            $variantName = $values->pluck('name')->join(' / ');
            $variantSku = $product->sku.'-'.collect($combo)->join('-');

            $variant = $product->variants()->create([
                'color_id' => $this->resolveColorId($values),
                'size_id' => $this->resolveSizeId($values),
                'name' => $variantName,
                'sku' => $variantSku,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'stock_quantity' => 0,
                'is_default' => $markDefault,
                'is_active' => true,
            ]);

            $variant->attributeValues()->sync($combo);
            $existingSignatures->put($signature, true);
            $created++;
            $markDefault = false;
        }

        $product->update(['has_variants' => true]);

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', "Generated {$created} variants. Skipped {$skipped} existing combinations.");
    }

    public function regenerate(Product $product): RedirectResponse
    {
        $variantAttributes = Attribute::query()
            ->with(['values' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->where('is_variant', true)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->filter(fn ($attribute) => $attribute->values->isNotEmpty());

        if ($variantAttributes->isEmpty()) {
            return redirect()
                ->route('admin.products.variants.index', $product)
                ->with('success', 'No active variant attributes with values are available for regeneration.');
        }

        $groupedValueIds = $variantAttributes
            ->map(fn ($attribute) => $attribute->values->pluck('id')->map(fn ($id) => (int) $id)->values())
            ->values();

        $attributeValueMap = AttributeValue::query()
            ->with('attribute')
            ->whereIn('id', $groupedValueIds->flatten()->all())
            ->get()
            ->keyBy('id');

        [$created, $skipped] = $this->generateVariantsFromGroups($product, $groupedValueIds, $attributeValueMap);

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', "Regenerated missing variants. Created {$created} and skipped {$skipped} existing combinations.");
    }

    private function generateVariantsFromGroups(Product $product, Collection $groupedValueIds, Collection $attributeValueMap): array
    {
        $combinations = $this->cartesianProduct($groupedValueIds->all());

        $existingSignatures = $product->variants()
            ->with('attributeValues:id')
            ->get()
            ->mapWithKeys(fn ($variant) => [
                $variant->attributeValues->pluck('id')->sort()->values()->join('-') => true,
            ]);

        $created = 0;
        $skipped = 0;
        $markDefault = $product->variants()->where('is_default', true)->doesntExist();

        foreach ($combinations as $combo) {
            $signature = collect($combo)->sort()->values()->join('-');

            if ($existingSignatures->has($signature)) {
                $skipped++;
                continue;
            }

            $values = collect($combo)->map(fn ($id) => $attributeValueMap[$id])->values();
            $variantName = $values->pluck('name')->join(' / ');
            $variantSku = $product->sku.'-'.collect($combo)->join('-');

            $variant = $product->variants()->create([
                'color_id' => $this->resolveColorId($values),
                'size_id' => $this->resolveSizeId($values),
                'name' => $variantName,
                'sku' => $variantSku,
                'price' => $product->price,
                'sale_price' => $product->sale_price,
                'stock_quantity' => 0,
                'is_default' => $markDefault,
                'is_active' => true,
            ]);

            $variant->attributeValues()->sync($combo);
            $existingSignatures->put($signature, true);
            $created++;
            $markDefault = false;
        }

        $product->update(['has_variants' => true]);

        return [$created, $skipped];
    }

    private function cartesianProduct(array $groups): array
    {
        $result = [[]];

        foreach ($groups as $group) {
            $append = [];

            foreach ($result as $product) {
                foreach ($group as $item) {
                    $append[] = [...$product, $item];
                }
            }

            $result = $append;
        }

        return $result;
    }

    private function resolveColorId(Collection $values): ?int
    {
        $colorValue = $values->first(fn ($value) => Str::lower($value->attribute->slug) === 'color');

        if (! $colorValue) {
            return null;
        }

        return Color::query()
            ->where('slug', $colorValue->slug)
            ->orWhere('name', $colorValue->name)
            ->value('id');
    }

    private function resolveSizeId(Collection $values): ?int
    {
        $sizeValue = $values->first(fn ($value) => Str::lower($value->attribute->slug) === 'size');

        if (! $sizeValue) {
            return null;
        }

        return Size::query()
            ->where('slug', $sizeValue->slug)
            ->orWhere('name', $sizeValue->name)
            ->orWhere('code', $sizeValue->value ?: $sizeValue->name)
            ->value('id');
    }
}
