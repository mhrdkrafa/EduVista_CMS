<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Document::public()->with(['category', 'institution']);

        if ($categorySlug = $request->input('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($institutionSlug = $request->input('institution')) {
            $query->whereHas('institution', fn ($q) => $q->where('slug', $institutionSlug));
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $documents = $query->latest('published_at')->paginate(10)->withQueryString();
        $categories = Category::where('type', 'document')->where('is_active', true)->get();
        $institutions = Institution::active()->get();

        return view('public.documents.index', compact('documents', 'categories', 'institutions'));
    }

    public function download(string $slug)
    {
        $doc = Document::where('slug', $slug)
            ->where('is_public', true)
            ->firstOrFail();

        $doc->increment('download_count');

        if (Storage::disk('public')->exists($doc->file_path)) {
            return Storage::disk('public')->download($doc->file_path, $doc->file_name ?? "{$doc->slug}.pdf");
        }

        // If sample seeded file path doesn't exist on disk, redirect or response with generated download notice
        return response()->streamDownload(function () use ($doc) {
            echo "EduVista CMS Document: {$doc->title}\nVersion: {$doc->version}\nPublished: {$doc->published_at}";
        }, $doc->file_name ?? "{$doc->slug}.txt", [
            'Content-Type' => 'text/plain',
        ]);
    }
}
