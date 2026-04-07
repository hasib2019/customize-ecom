<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LandingPageController extends Controller
{
    public function index(): View
    {
        return view('admin.landing-pages.index', [
            'landingPages' => LandingPage::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.landing-pages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $landingPage = LandingPage::create($this->validatedData($request));

        $this->syncHomePage($landingPage);

        return redirect()
            ->route('admin.landing-pages.index')
            ->with('success', 'Landing page created successfully.');
    }

    public function show(LandingPage $landingPage): View
    {
        return view('admin.landing-pages.show', [
            'landingPage' => $landingPage,
        ]);
    }

    public function edit(LandingPage $landingPage): View
    {
        return view('admin.landing-pages.edit', [
            'landingPage' => $landingPage,
        ]);
    }

    public function update(Request $request, LandingPage $landingPage): RedirectResponse
    {
        $landingPage->update($this->validatedData($request, $landingPage));

        $this->syncHomePage($landingPage);

        return redirect()
            ->route('admin.landing-pages.index')
            ->with('success', 'Landing page updated successfully.');
    }

    public function destroy(LandingPage $landingPage): RedirectResponse
    {
        $landingPage->delete();

        return redirect()
            ->route('admin.landing-pages.index')
            ->with('success', 'Landing page deleted successfully.');
    }

    private function validatedData(Request $request, ?LandingPage $landingPage = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('landing_pages', 'slug')->ignore($landingPage?->id)],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string'],
            'primary_button_label' => ['nullable', 'string', 'max:255'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_label' => ['nullable', 'string', 'max:255'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'feature_items_text' => ['nullable', 'string'],
            'footer_note' => ['nullable', 'string'],
        ]);

        return [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'eyebrow' => $validated['eyebrow'] ?? null,
            'hero_title' => $validated['hero_title'],
            'hero_description' => $validated['hero_description'] ?? null,
            'primary_button_label' => $validated['primary_button_label'] ?? null,
            'primary_button_url' => $validated['primary_button_url'] ?? null,
            'secondary_button_label' => $validated['secondary_button_label'] ?? null,
            'secondary_button_url' => $validated['secondary_button_url'] ?? null,
            'feature_items' => collect(preg_split('/\r\n|\r|\n/', $validated['feature_items_text'] ?? ''))
                ->map(fn ($item) => trim($item))
                ->filter()
                ->values()
                ->all(),
            'footer_note' => $validated['footer_note'] ?? null,
            'is_home' => $request->boolean('is_home'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function syncHomePage(LandingPage $landingPage): void
    {
        if (! $landingPage->is_home) {
            return;
        }

        LandingPage::query()
            ->whereKeyNot($landingPage->id)
            ->where('is_home', true)
            ->update(['is_home' => false]);
    }
}
