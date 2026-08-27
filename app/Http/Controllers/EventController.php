<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::published()->with('institution');

        if ($institutionSlug = $request->input('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('slug', $institutionSlug));
        }

        $upcomingEvents = (clone $query)->where('starts_at', '>=', now())->orderBy('starts_at')->paginate(6, ['*'], 'upcoming_page');
        $pastEvents = (clone $query)->where('starts_at', '<', now())->orderByDesc('starts_at')->paginate(6, ['*'], 'past_page');

        $institutions = Institution::active()->get();

        return view('public.events.index', compact('upcomingEvents', 'pastEvents', 'institutions'));
    }

    public function show(string $slug): View
    {
        $event = Event::where('slug', $slug)
            ->where('is_published', true)
            ->with('institution')
            ->firstOrFail();

        $relatedEvents = Event::published()
            ->where('id', '!=', $event->id)
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at')
            ->limit(3)
            ->get();

        return view('public.events.show', compact('event', 'relatedEvents'));
    }
}
