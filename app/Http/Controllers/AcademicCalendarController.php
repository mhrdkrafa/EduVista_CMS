<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendar;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $query = AcademicCalendar::active()->with('institution');

        if ($institutionSlug = $request->input('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('slug', $institutionSlug));
        }

        $calendars = $query->orderBy('academic_year', 'desc')->orderBy('start_date')->get();
        $institutions = Institution::active()->get();

        return view('public.academic-calendar.index', compact('calendars', 'institutions'));
    }
}
