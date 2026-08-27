<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\WebsiteSetting;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $institutions = Institution::active()->get();
        $totalStudents = $institutions->sum('student_count');
        $totalTeachers = $institutions->sum('teacher_count');

        $vision = WebsiteSetting::get('org_vision');
        $mission = WebsiteSetting::get('org_mission');

        return view('public.about', compact('institutions', 'totalStudents', 'totalTeachers', 'vision', 'mission'));
    }
}
