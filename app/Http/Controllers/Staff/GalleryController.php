<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\GalleryCategory;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\Media\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): View
    {
        return view('staff-portal.gallery.index', [
            'noindex' => true,
            'metaTitle' => 'Gallery',
            'items' => GalleryItem::ordered()->paginate(24),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::enum(GalleryCategory::class)],
            'alt_text' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'file', 'mimes:jpeg,png,webp', 'max:4096'],
        ]);

        $validated['image_path'] = $this->images->store($request->file('image'), 'gallery');
        GalleryItem::create($validated);

        return back()->with('status', 'Image added to gallery.');
    }

    public function togglePublish(GalleryItem $galleryItem): RedirectResponse
    {
        $galleryItem->update(['published' => ! $galleryItem->published]);

        return back()->with('status', 'Visibility updated.');
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        $this->images->delete($galleryItem->image_path);
        $galleryItem->delete();

        return back()->with('status', 'Image removed.');
    }
}
