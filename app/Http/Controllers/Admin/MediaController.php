<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaUploader;
use App\Support\Auditor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $media = Media::query()
            ->latest()
            ->when($request->string('q')->toString(), fn ($q, $search) => $q->where('original_name', 'like', '%'.$search.'%'))
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', compact('media'));
    }

    public function json(Request $request): JsonResponse
    {
        $media = Media::query()
            ->latest()
            ->when($request->string('q')->toString(), fn ($q, $search) => $q->where('original_name', 'like', '%'.$search.'%'))
            ->limit(48)
            ->get()
            ->map(fn (Media $item) => [
                'id' => $item->id,
                'url' => $item->url(),
                'alt' => $item->alt,
                'name' => $item->original_name,
            ]);

        return response()->json(['data' => $media]);
    }

    public function store(Request $request, MediaUploader $uploader): RedirectResponse|JsonResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:'.config('hamiltech.upload.max_kilobytes')],
            'alt' => ['nullable', 'string', 'max:180'],
        ]);

        $media = $uploader->store($request->file('file'), $request->string('alt')->toString() ?: null);
        Auditor::record('media.uploaded', $media);

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $media->id,
                'url' => $media->url(),
                'alt' => $media->alt,
                'name' => $media->original_name,
            ]);
        }

        return back()->with('success', 'Fichier importé.');
    }

    public function destroy(Media $medium, MediaUploader $uploader): RedirectResponse
    {
        Auditor::record('media.deleted', $medium, ['name' => $medium->original_name]);
        $uploader->delete($medium);

        return back()->with('success', 'Fichier supprimé.');
    }
}
