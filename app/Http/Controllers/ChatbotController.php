<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function respond(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:500'],
        ]);

        $message = trim($validated['message']);
        $answer = $this->answerFromClinicData($message);

        $openAiKey = config('services.openai.key');
        if ($openAiKey) {
            $modelAnswer = $this->askOpenAi($openAiKey, $message);
            if ($modelAnswer !== null) {
                $answer = $modelAnswer;
            }
        }

        return response()->json(['answer' => $answer]);
    }

    private function answerFromClinicData(string $message): string
    {
        $settings = $this->settings();
        $text = mb_strtolower($message);

        if (str_contains($text, 'appointment') || str_contains($text, 'book') || str_contains($text, 'visit')) {
            return 'You can request an appointment through our booking page. The clinic team will confirm the date and time with you.';
        }

        if (str_contains($text, 'hour') || str_contains($text, 'open') || str_contains($text, 'timing')) {
            $hours = $settings['opening_hours'] ?: 'Please contact the clinic for current opening hours.';

            return 'Clinic opening hours: '.$hours;
        }

        if (str_contains($text, 'where') || str_contains($text, 'address') || str_contains($text, 'location') || str_contains($text, 'direction')) {
            $address = $settings['address'] ?: 'Sector 2, Central Spine, Vidyadhar Nagar, Jaipur, Rajasthan 302039';

            return 'You can find M Dental clinic at '.$address.'.';
        }

        if (str_contains($text, 'phone') || str_contains($text, 'call') || str_contains($text, 'email') || str_contains($text, 'contact')) {
            $phone = $settings['phone'] ?: 'Please use the contact page to send the clinic a message.';
            $email = $settings['email'] ? ' Email: '.$settings['email'].'.' : '';

            return 'Clinic phone: '.$phone.'.'.$email;
        }

        if (str_contains($text, 'service') || str_contains($text, 'treatment') || str_contains($text, 'dentist')) {
            $titles = ContentItem::query()
                ->whereIn('type', ['service', 'treatment'])
                ->where('is_published', true)
                ->orderBy('title')
                ->limit(8)
                ->pluck('title')
                ->all();

            if ($titles !== []) {
                return 'Available care includes: '.implode(', ', $titles).'. Your dentist can explain which option is suitable after an assessment.';
            }

            return 'Please visit our Services and Treatments pages for available care options.';
        }

        if (str_contains($text, 'hello') || str_contains($text, 'hi') || str_contains($text, 'help')) {
            return 'Hello! I can help with clinic hours, location, contact details, services, treatments, and booking.';
        }

        if (str_contains($text, 'pain') || str_contains($text, 'swelling') || str_contains($text, 'bleeding') || str_contains($text, 'emergency')) {
            return 'For severe pain, swelling, bleeding, injury, or breathing difficulty, contact the clinic promptly or seek urgent medical care. This chat cannot provide emergency diagnosis.';
        }

        return 'I can help with appointments, opening hours, location, contact details, and dental services. For personal treatment advice, please contact the clinic team.';
    }

    private function askOpenAi(string $apiKey, string $message): ?string
    {
        $settings = $this->settings();
        $clinicContext = implode("\n", [
            'Clinic: '.($settings['brand_name'] ?: 'M Dental clinic'),
            'Address: '.($settings['address'] ?: 'Available on the contact page'),
            'Phone: '.($settings['phone'] ?: 'Available on the contact page'),
            'Email: '.($settings['email'] ?: 'Available on the contact page'),
            'Opening hours: '.($settings['opening_hours'] ?: 'Please contact the clinic'),
            'Never diagnose or replace a dental professional.',
        ]);

        try {
            $response = Http::timeout(12)->withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    ['role' => 'system', 'content' => 'You are the helpful website assistant for M Dental clinic. Use only the clinic context when discussing clinic details. Be concise, friendly, and direct patients to the clinic team or an emergency service when appropriate.'.$clinicContext],
                    ['role' => 'user', 'content' => $message],
                ],
                'max_tokens' => 180,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $answer = $response->json('choices.0.message.content');

            return is_string($answer) && trim($answer) !== '' ? trim($answer) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function settings(): array
    {
        $defaults = [
            'brand_name' => 'M Dental clinic',
            'phone' => '',
            'email' => '',
            'address' => '',
            'opening_hours' => '',
        ];

        return array_merge($defaults, SiteSetting::query()->pluck('value', 'key')->all());
    }
}
