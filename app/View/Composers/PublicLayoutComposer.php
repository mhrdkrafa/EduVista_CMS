<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class PublicLayoutComposer
{
    public function compose(View $view): void
    {
        $primaryMenu = Menu::with(['items.children' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }])
            ->where('location', 'primary')
            ->where('is_active', true)
            ->first();

        $footerMenu = Menu::with(['allItems' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }])
            ->where('location', 'footer')
            ->where('is_active', true)
            ->first();

        $settings = WebsiteSetting::all()->pluck('value', 'key')->toArray();

        $view->with([
            'primaryMenu' => $primaryMenu,
            'footerMenu' => $footerMenu,
            'siteSettings' => $settings,
        ]);
    }
}
