<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\ContentItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $settings = [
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
            'address' => 'Sector 2, Central Spine, Vidyadhar Nagar, Jaipur, Jaipur Nagar Nigam Area, Rajasthan 302039',
            'opening_hours' => '',
            'map_embed_url' => '',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if (! ContentItem::where('type', 'treatment')->exists()) {
            $treatments = [
                ['category' => 'Preventive care', 'title' => 'Dental examination', 'description' => 'A dental assessment helps identify concerns and gives you an opportunity to discuss your oral health and care options.', 'sort_order' => 10],
                ['category' => 'Preventive care', 'title' => 'Professional cleaning', 'description' => 'A clinician can assess plaque and tartar buildup and advise whether a professional cleaning is appropriate for you.', 'sort_order' => 20],
                ['category' => 'Restorative care', 'title' => 'Tooth-coloured fillings', 'description' => 'A filling may be used to repair a tooth affected by decay or minor damage. Your dentist can explain the suitable materials and steps.', 'sort_order' => 30],
                ['category' => 'Restorative care', 'title' => 'Root canal treatment', 'description' => 'This treatment addresses problems within a tooth. An examination helps determine whether it is appropriate and what the treatment may involve.', 'sort_order' => 40],
                ['category' => 'Restorative care', 'title' => 'Crowns and bridges', 'description' => 'Crowns and bridges are options used to restore or replace teeth in some situations. Your dentist can explain which options suit your needs.', 'sort_order' => 50],
                ['category' => 'Tooth replacement', 'title' => 'Dental implants', 'description' => 'Implants are one option for replacing missing teeth. Suitability depends on individual oral health and a clinical assessment.', 'sort_order' => 60],
                ['category' => 'Tooth replacement', 'title' => 'Dentures', 'description' => 'Dentures may replace some or all missing teeth. A dental professional can discuss the available types, fit, and ongoing care.', 'sort_order' => 70],
                ['category' => 'Orthodontic care', 'title' => 'Braces and clear aligners', 'description' => 'Orthodontic options can help address tooth position and spacing. An assessment helps determine which approaches may be suitable.', 'sort_order' => 80],
                ['category' => 'Cosmetic care', 'title' => 'Teeth whitening', 'description' => 'Ask a dental professional about whitening options and whether they are appropriate for your teeth and oral health.', 'sort_order' => 90],
            ];

            foreach ($treatments as $treatment) {
                ContentItem::create([
                    'type' => 'treatment',
                    ...$treatment,
                    'is_published' => true,
                ]);
            }
        }

        if (! ContentItem::where('type', 'service')->exists()) {
            $services = [
                ['category' => 'Preventive and routine care', 'title' => 'Dental assessment and prevention', 'description' => 'A routine assessment can help you discuss your oral health, questions, and possible preventive care with a dental professional.', 'sort_order' => 10],
                ['category' => 'Preventive and routine care', 'title' => 'Gum health care', 'description' => 'A dental professional can assess gum health and explain care or referral options based on clinical findings.', 'sort_order' => 20],
                ['category' => 'Preventive and routine care', 'title' => 'Oral health screening', 'description' => 'A screening involves checking oral tissues and discussing any findings and appropriate next steps with you.', 'sort_order' => 30],
                ['category' => 'Care for specific needs', 'title' => "Children's dental visits", 'description' => 'A child’s visit can focus on age-appropriate oral health guidance and an assessment suited to the child.', 'sort_order' => 40],
                ['category' => 'Care for specific needs', 'title' => 'Urgent dental assessment', 'description' => 'If you have sudden pain, swelling, or injury, contact the clinic to ask about assessment and appropriate next steps.', 'sort_order' => 50],
                ['category' => 'Coordinated oral health care', 'title' => 'Jaw and bite assessment', 'description' => 'A dental professional can assess jaw discomfort or bite concerns and discuss suitable care or referral options.', 'sort_order' => 60],
                ['category' => 'Coordinated oral health care', 'title' => 'Complex care planning', 'description' => 'When several concerns need attention, a coordinated assessment can help explain possible treatment stages and priorities.', 'sort_order' => 70],
                ['category' => 'Coordinated oral health care', 'title' => 'Smile and cosmetic consultation', 'description' => 'Discuss your goals and oral health with a dental professional before considering cosmetic care options.', 'sort_order' => 80],
            ];

            foreach ($services as $service) {
                ContentItem::create([
                    'type' => 'service',
                    ...$service,
                    'is_published' => true,
                ]);
            }
        }
    }
}
