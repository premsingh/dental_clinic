<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const GROUPS = [
        'homepage' => [
            'title' => 'Homepage',
            'fields' => [
                'tagline' => ['label' => 'Short tagline', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                'hero_title' => ['label' => 'Hero headline', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'hero_text' => ['label' => 'Hero introduction', 'type' => 'textarea', 'rules' => 'required|string|max:1000'],
                'hero_fact_1' => ['label' => 'Trust highlight 1', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                'hero_fact_2' => ['label' => 'Trust highlight 2', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                'hero_fact_3' => ['label' => 'Trust highlight 3', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
            ],
        ],
        'pages' => [
            'title' => 'About and vision',
            'fields' => [
                'about_title' => ['label' => 'About page heading', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'about_text' => ['label' => 'About page content', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
                'vision_title' => ['label' => 'Vision page heading', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'vision_text' => ['label' => 'Owner vision and message', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
            ],
        ],
        'treatments' => [
            'title' => 'Treatments page',
            'fields' => [
                'treatments_title' => ['label' => 'Page heading', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'treatments_intro' => ['label' => 'Page introduction', 'type' => 'textarea', 'rules' => 'required|string|max:1500'],
                'treatments_note' => ['label' => 'Treatment information note', 'type' => 'textarea', 'rules' => 'required|string|max:1500'],
            ],
        ],
        'services' => [
            'title' => 'Services page',
            'fields' => [
                'services_title' => ['label' => 'Page heading', 'type' => 'text', 'rules' => 'required|string|max:180'],
                'services_intro' => ['label' => 'Page introduction', 'type' => 'textarea', 'rules' => 'required|string|max:1500'],
                'services_note' => ['label' => 'Service information note', 'type' => 'textarea', 'rules' => 'required|string|max:1500'],
            ],
        ],
        'contact' => [
            'title' => 'Contact and location',
            'fields' => [
                'phone' => ['label' => 'Phone number', 'type' => 'text', 'rules' => 'nullable|string|max:40'],
                'email' => ['label' => 'Email address', 'type' => 'email', 'rules' => 'nullable|email|max:255'],
                'address' => ['label' => 'Clinic address', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                'opening_hours' => ['label' => 'Opening hours', 'type' => 'textarea', 'rules' => 'nullable|string|max:1000'],
                'map_embed_url' => ['label' => 'Map embed URL', 'type' => 'url', 'rules' => 'nullable|url|max:2048'],
            ],
        ],
    ];

    public function edit(string $group): View
    {
        abort_unless(isset(self::GROUPS[$group]), 404);

        return view('admin.settings', [
            'group' => $group,
            'groupTitle' => self::GROUPS[$group]['title'],
            'fields' => self::GROUPS[$group]['fields'],
            'values' => SiteSetting::query()->pluck('value', 'key')->all(),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        abort_unless(isset(self::GROUPS[$group]), 404);

        $rules = [];
        foreach (self::GROUPS[$group]['fields'] as $key => $field) {
            $rules["settings.$key"] = $field['rules'];
        }

        $validated = $request->validate($rules);
        foreach ($validated['settings'] ?? [] as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Settings saved.');
    }
}
