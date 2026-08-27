<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $institutions = Institution::active()->with('socialLinks')->get();
        $settings = WebsiteSetting::all()->pluck('value', 'key');

        return view('public.contact', compact('institutions', 'settings'));
    }
}
