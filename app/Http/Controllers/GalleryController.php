<?php

namespace App\Http\Controllers;

use App\Models\GalleryAlbum;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $query = GalleryAlbum::published()->with(['photos', 'institution']);

        if ($institutionSlug = $request->input('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('slug', $institutionSlug));
        }

        $albums = $query->latest('event_date')->paginate(9);
        $institutions = Institution::active()->get();

        return view('public.gallery.index', compact('albums', 'institutions'));
    }

    public function show(string $slug): View
    {
        $album = GalleryAlbum::where('slug', $slug)
            ->where('is_published', true)
            ->with(['photos' => fn ($q) => $q->orderBy('sort_order'), 'institution'])
            ->firstOrFail();

        $relatedAlbums = GalleryAlbum::published()
            ->where('id', '!=', $album->id)
            ->latest('event_date')
            ->limit(3)
            ->get();

        return view('public.gallery.show', compact('album', 'relatedAlbums'));
    }
}
