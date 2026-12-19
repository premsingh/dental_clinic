<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('site.home', [
            'settings' => $this->settings(),
            'services' => $this->homeItems('service', 4),
            'treatments' => $this->homeItems('treatment', 4),
            'staff' => $this->homeItems('staff', 3),
            'facilities' => $this->homeItems('facility', 3),
            'testimonials' => $this->homeItems('testimonial', 3),
            'gallery' => $this->homeItems('gallery', 4),
        ]);
    }

    public function about(): View
    {
        return $this->textPage('about_title', 'About M Dental clinic', 'about_text', 'Learn about our clinic and approach to patient care.');
    }

    public function vision(): View
    {
        return $this->textPage('vision_title', 'Our vision', 'vision_text', 'A message from the clinic owner.');
    }

    public function facilities(): View
    {
        return $this->listingPage('facility', 'Our Facilities', 'Explore the spaces and equipment available at M Dental clinic.');
    }

    public function services(): View
    {
        $settings = $this->settings();

        return view('site.services', [
            'settings' => $settings,
            'title' => $settings['services_title'],
            'intro' => $settings['services_intro'],
            'note' => $settings['services_note'],
            'groups' => $this->items('service')->get()->groupBy(fn (ContentItem $item) => $item->category ?: 'Other services'),
        ]);
    }

    public function service(ContentItem $service): View
    {
        abort_unless($service->type === 'service' && $service->is_published, 404);

        return view('site.service', [
            'settings' => $this->settings(),
            'service' => $service,
        ]);
    }

    public function treatments(): View
    {
        $settings = $this->settings();

        return view('site.treatments', [
            'settings' => $settings,
            'title' => $settings['treatments_title'],
            'intro' => $settings['treatments_intro'],
            'note' => $settings['treatments_note'],
            'groups' => $this->items('treatment')->get()->groupBy(fn (ContentItem $item) => $item->category ?: 'Other treatments'),
        ]);
    }

    public function treatment(ContentItem $treatment): View
    {
        abort_unless($treatment->type === 'treatment' && $treatment->is_published, 404);

        return view('site.treatment', [
            'settings' => $this->settings(),
            'treatment' => $treatment,
        ]);
    }

    public function team(): View
    {
        return $this->listingPage('staff', 'Doctors & Staff', 'Meet the people who care for our patients.');
    }

    public function testimonials(): View
    {
        return $this->listingPage('testimonial', 'Patient Testimonials', 'Read feedback shared by our patients.');
    }

    public function gallery(): View
    {
        return $this->listingPage('gallery', 'Clinic Gallery', 'Take a look around M Dental clinic.');
    }

    public function contact(): View
    {
        $settings = $this->settings();
        $settings['address'] = $settings['address'] ?: 'Sector 2, Central Spine, Vidyadhar Nagar, Jaipur, Jaipur Nagar Nigam Area, Rajasthan 302039';
        $settings['map_embed_url'] = $settings['map_embed_url']
            ?: 'https://www.google.com/maps?q='.urlencode($settings['address']).'&output=embed';

        return view('site.contact', ['settings' => $settings]);
    }

    private function textPage(string $titleKey, string $fallbackTitle, string $textKey, string $fallbackText): View
    {
        $settings = $this->settings();

        return view('site.text-page', [
            'settings' => $settings,
            'title' => $settings[$titleKey] ?: $fallbackTitle,
            'text' => $settings[$textKey] ?: $fallbackText,
        ]);
    }

    private function listingPage(string $type, string $title, string $intro): View
    {
        $items = $this->items($type);
        if ($type === 'staff') {
            $items->with('services');
        }

        return view('site.listing', [
            'settings' => $this->settings(),
            'items' => $items->get(),
            'title' => $title,
            'intro' => $intro,
            'type' => $type,
        ]);
    }

    private function items(string $type)
    {
        return ContentItem::published()->where('type', $type);
    }

    private function homeItems(string $type, int $limit)
    {
        $query = ContentItem::query()
            ->where('type', $type)
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('title');

        if ($type === 'staff') {
            $query->with('services');
        }

        return $query->limit($limit)->get();
    }

    public function bookingSettings(): array
    {
        return $this->settings();
    }

    private function settings(): array
    {
        $defaults = [
            'brand_name' => 'M Dental clinic',
            'tagline' => 'Thoughtful dental care, centered around you.',
            'hero_title' => 'A healthier smile starts with a conversation.',
            'hero_text' => 'Get to know our clinic, explore the care we offer, and request a visit at a time that works for you.',
            'hero_fact_1' => 'Care explained clearly',
            'hero_fact_2' => 'Appointments by request',
            'hero_fact_3' => 'A team focused on comfort',
            'about_title' => 'About M Dental clinic',
            'about_text' => 'We are here to make it easier to understand your dental care options. Contact our team to learn more about the clinic and the services available.',
            'vision_title' => 'A vision for thoughtful dental care',
            'vision_text' => 'Our vision is to create a welcoming place where every patient is heard, understands their options, and can make informed decisions about their dental care.',
            'treatments_title' => 'Dental treatments',
            'treatments_intro' => 'Explore treatment information from M Dental clinic. Learn what different options involve, then speak with our team about what may suit your needs.',
            'treatments_note' => 'The right treatment starts with a diagnosis. Your dentist can explain suitable options, expected steps, and aftercare for your individual needs.',
            'services_title' => 'Oral health services',
            'services_intro' => 'Explore care options for different oral health needs, from preventive visits to focused assessments and coordinated care.',
            'services_note' => 'Each service begins with an assessment. A dental professional can explain the possible next steps based on your individual needs.',
            'phone' => '',
            'email' => '',
            'address' => '',
            'opening_hours' => '',
            'map_embed_url' => '',
        ];

        return array_merge($defaults, SiteSetting::query()->pluck('value', 'key')->all());
    }
}
