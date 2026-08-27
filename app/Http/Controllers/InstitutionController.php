<?php

namespace App\Http\Controllers;

use App\Models\Institution;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InstitutionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Institution::active();

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $institutions = $query->get();
        $types = Institution::where('is_active', true)->distinct()->pluck('type');

        return view('public.institutions.index', compact('institutions', 'types'));
    }

    public function show(string $slug): View
    {
        $institution = Institution::where('slug', $slug)
            ->where('is_active', true)
            ->with(['socialLinks', 'events' => fn ($q) => $q->upcoming()->limit(3)])
            ->firstOrFail();

        $relatedPosts = Post::published()
            ->where('institution_id', $institution->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('public.institutions.show', compact('institution', 'relatedPosts'));
    }
}
