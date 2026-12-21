<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admin.gallery.index', [
            'items' => ContentItem::query()
                ->where('type', 'gallery')
                ->orderBy('sort_order')
                ->orderBy('title')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.gallery.form', ['item' => new ContentItem]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'sort_order' => ['required', 'integer', 'between:0,9999'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096'],
        ]);

        $imagePath = $request->file('image')->store('clinic', 'public');
        if (! $imagePath) {
            throw new \RuntimeException('Unable to store the gallery image.');
        }

        ContentItem::create([
            'type' => 'gallery',
            'title' => $data['title'],
            'sort_order' => $data['sort_order'],
            'description' => $data['description'] ?? null,
            'image_path' => $imagePath,
            'image_alt' => $data['title'],
            'is_published' => true,
            'is_featured' => false,
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image added.');
    }

    public function edit(ContentItem $galleryItem): View
    {
        abort_unless($galleryItem->type === 'gallery', 404);

        return view('admin.gallery.form', ['item' => $galleryItem]);
    }

    public function update(Request $request, ContentItem $galleryItem): RedirectResponse
    {
        abort_unless($galleryItem->type === 'gallery', 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'sort_order' => ['required', 'integer', 'between:0,9999'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096'],
        ]);

        $previousImagePath = $galleryItem->image_path;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('clinic', 'public');
            if (! $imagePath) {
                throw new \RuntimeException('Unable to store the gallery image.');
            }

            $data['image_path'] = $imagePath;
        }

        unset($data['image']);
        $data['image_alt'] = $data['title'];
        $galleryItem->update($data);

        if (isset($data['image_path']) && $previousImagePath) {
            Storage::disk('public')->delete($previousImagePath);
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image updated.');
    }

    public function destroy(ContentItem $galleryItem): RedirectResponse
    {
        abort_unless($galleryItem->type === 'gallery', 404);

        $galleryItem->delete();

        if ($galleryItem->image_path) {
            Storage::disk('public')->delete($galleryItem->image_path);
        }

        return redirect()->route('admin.gallery.index')->with('success', 'Gallery image deleted.');
    }
}
