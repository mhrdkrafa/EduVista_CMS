<?php

namespace App\Http\Controllers;

use App\Models\AdmissionProgram;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function index(): View
    {
        $programs = AdmissionProgram::with(['institutions', 'requirements', 'steps', 'fees', 'faqs', 'brochureDocument'])
            ->orderByDesc('academic_year')
            ->get();

        $activeProgram = $programs->first(fn ($p) => $p->isOpen()) ?? $programs->first();

        return view('public.admissions.index', compact('programs', 'activeProgram'));
    }

    public function show(string $slug): View
    {
        $program = AdmissionProgram::where('slug', $slug)
            ->with(['institutions', 'requirements', 'steps', 'fees', 'faqs', 'brochureDocument'])
            ->firstOrFail();

        return view('public.admissions.show', compact('program'));
    }
}
