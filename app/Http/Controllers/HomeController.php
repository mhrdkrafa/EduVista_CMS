<?php

namespace App\Http\Controllers;

use App\Models\HomepageSection;
use App\Services\HomepageSectionRegistry;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sections = HomepageSection::enabled()->orderBy('sort_order')->get();

        $sectionData = [];
        foreach ($sections as $sec) {
            $sectionData[$sec->id] = HomepageSectionRegistry::resolveDataForType(
                $sec->type,
                (array) ($sec->config ?? [])
            );
        }

        return view('public.home', compact('sections', 'sectionData'));
    }
}
