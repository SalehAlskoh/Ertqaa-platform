<?php

namespace App\Http\Controllers;

use App\Models\PublicAnnouncement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PublicAnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $request->user()?->loadMissing('roles');
        $request->validate(['q' => ['nullable', 'string', 'max:200']]);

        return view('public.announcements.index', ['announcements' => PublicAnnouncement::published()->with('author')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$request->string('q').'%')->orWhere('body', 'like', '%'.$request->string('q').'%')))
            ->orderByDesc('published_at')->orderByDesc('id')->paginate(12)->withQueryString()]);
    }

    public function show(Request $request, PublicAnnouncement $publicAnnouncement)
    {
        $request->user()?->loadMissing('roles');
        abort_unless($publicAnnouncement->publication_status === 'published', 404);
        Gate::authorize('view', $publicAnnouncement);

        return view('public.announcements.show', ['announcement' => $publicAnnouncement->load('author')]);
    }

    public function image(Request $request, PublicAnnouncement $publicAnnouncement)
    {
        // A previously known asset URL must not bypass unpublishing or draft privacy.
        abort_unless($publicAnnouncement->publication_status === 'published' || ($request->user()?->can('update', $publicAnnouncement) ?? false), 404);
        abort_unless($publicAnnouncement->image_url !== null && Storage::disk('local')->exists($publicAnnouncement->image_path), 404);

        return Storage::disk('local')->response($publicAnnouncement->image_path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
