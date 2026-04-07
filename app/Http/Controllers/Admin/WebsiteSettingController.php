<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class WebsiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.website-settings.edit', [
            'setting' => WebsiteSetting::query()->firstOrCreate([], [
                'site_name' => 'SuperFirst Ecommerce',
                'currency_code' => 'BDT',
                'currency_symbol' => 'Tk',
                'is_store_open' => true,
            ]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'support_email' => ['nullable', 'email', 'max:255'],
            'support_phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'currency_code' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:10'],
        ]);

        $setting = WebsiteSetting::query()->firstOrCreate([], [
            'site_name' => 'SuperFirst Ecommerce',
            'currency_code' => 'BDT',
            'currency_symbol' => 'Tk',
            'is_store_open' => true,
        ]);

        $setting->update([
            ...$validated,
            'is_store_open' => $request->boolean('is_store_open'),
        ]);

        return redirect()
            ->route('admin.website-settings.edit')
            ->with('success', 'Website settings updated successfully.');
    }
}
