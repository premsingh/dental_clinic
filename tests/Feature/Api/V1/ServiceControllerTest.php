<?php

namespace Tests\Feature\Api\V1;

use App\Models\ContentItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_published_services_in_versioned_json(): void
    {
        $publishedService = ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive care',
            'title' => 'Dental assessment',
            'subtitle' => 'Routine examination',
            'description' => 'A routine assessment of oral health.',
            'image_path' => 'clinic/dental-assessment.jpg',
            'sort_order' => 1,
            'is_published' => true,
        ]);
        ContentItem::create([
            'type' => 'service',
            'category' => 'Family care',
            'title' => 'Children’s dental visit',
            'description' => 'Age-appropriate oral health guidance.',
            'sort_order' => 2,
            'is_published' => true,
        ]);
        ContentItem::create([
            'type' => 'service',
            'title' => 'Unpublished service',
            'is_published' => false,
        ]);
        ContentItem::create([
            'type' => 'treatment',
            'title' => 'Published treatment',
            'is_published' => true,
        ]);

        $this->getJson(route('api.v1.services.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    ['id', 'title', 'category', 'subtitle', 'description', 'image_url', 'image_alt', 'sort_order'],
                ],
            ])
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $publishedService->id)
            ->assertJsonPath('data.0.title', 'Dental assessment')
            ->assertJsonPath('data.0.image_url', asset('storage/clinic/dental-assessment.jpg'))
            ->assertJsonPath('data.0.image_alt', 'Dental assessment')
            ->assertJsonPath('data.1.title', 'Children’s dental visit')
            ->assertJsonPath('data.1.image_url', null);
    }
}
