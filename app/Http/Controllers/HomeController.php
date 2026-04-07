<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $landingPage = null;
        $websiteSetting = null;

        if (Schema::hasTable('landing_pages')) {
            $landingPage = LandingPage::query()
                ->where('is_active', true)
                ->where('is_home', true)
                ->latest('id')
                ->first();
        }

        if (Schema::hasTable('website_settings')) {
            $websiteSetting = WebsiteSetting::query()->first();
        }

        return view('home', [
            'landingPage' => $landingPage,
            'websiteSetting' => $websiteSetting,
            'defaultFeatureItems' => [
                'Multi landing page management',
                'Product, category, color, brand, and attribute management',
                'Role-based authentication and user management',
                'POS billing and quick sales processing',
                'Reports and analytics',
                'Website setup and business settings',
                'Courier system and shipment assignment',
                'Order lifecycle management',
                'Coupon and promotion management',
                'Invoice generation and printing',
                'Delivery and fulfillment tracking',
                'Recommended additions: inventory, supplier, payment, tax, return',
            ],
        ]);
    }
}
