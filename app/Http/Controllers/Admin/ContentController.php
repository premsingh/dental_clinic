<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentController extends Controller
{
    private const TYPES = [
        'facility' => 'Facility',
        'service' => 'Service',
        'treatment' => 'Treatment',
        'staff' => 'Doctor or staff member',
        'testimonial' => 'Testimonial',
        'gallery' => 'Gallery image',
    ];

    public function index(Request $request): View
    {
        $type = $request->query('type');
        abort_if($type && ! isset(self::TYPES[$type]), 404);

        return view('admin.content.index', [
            'items' => ContentItem::query()->when($type, fn ($query) => $query->where('type', $type))->orderBy('type')->orderBy('sort_order')->orderBy('title')->paginate(15)->withQueryString(),
            'types' => self::TYPES,
            'selectedType' => $type,
        ]);
    }

    public function create(): View
    {
        return view('admin.content.form', [
            'item' => new ContentItem(),
            'types' => self::TYPES,
            'services' => ContentItem::published()->where('type', 'service')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $serviceIds = $data['service_ids'] ?? [];
        unset($data['service_ids']);
        $data['image_path'] = $request->file('image')?->store('clinic', 'public');
        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        $content = ContentItem::create($data);
        if ($content->type === 'staff') {
            $content->services()->sync($serviceIds);
        }

        return redirect()->route('admin.content.index')->with('success', 'Content created.');
    }

    public function edit(ContentItem $content): View
    {
        return view('admin.content.form', [
            'item' => $content->load('services'),
            'types' => self::TYPES,
            'services' => ContentItem::published()->where('type', 'service')->get(),
        ]);
    }

    public function update(Request $request, ContentItem $content): RedirectResponse
    {
        $data = $this->validated($request, $content);
        $serviceIds = $data['service_ids'] ?? [];
        unset($data['service_ids']);

        if ($request->hasFile('image')) {
            if ($content->image_path) {
                Storage::disk('public')->delete($content->image_path);
            }
            $data['image_path'] = $request->file('image')->store('clinic', 'public');
        }

        unset($data['image']);
        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');
        $content->update($data);
        if ($content->type === 'staff') {
            $content->services()->sync($serviceIds);
        } else {
            $content->services()->detach();
        }

        return redirect()->route('admin.content.index')->with('success', 'Content updated.');
    }

    public function destroy(ContentItem $content): RedirectResponse
    {
        if ($content->image_path) {
            Storage::disk('public')->delete($content->image_path);
        }

        $content->delete();

        return back()->with('success', 'Content deleted.');
    }

    private function validated(Request $request, ?ContentItem $content = null): array
    {
        $rules = [
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'category' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:6000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'sort_order' => ['required', 'integer', 'between:0,9999'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => [
                Rule::exists('content_items', 'id')->where(fn ($query) => $query->where('type', 'service')),
            ],
        ];

        if (in_array($request->input('type'), ['treatment', 'service'], true)) {
            $rules['category'] = ['required', 'string', 'max:100'];
        }

        if ($request->input('type') === 'gallery' && ! $content?->image_path) {
            $rules['image'] = ['required', 'image', 'max:4096'];
        }

        return $request->validate($rules);
    }
}
