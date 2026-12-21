<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_returns_a_clinic_answer(): void
    {
        $this->postJson('/chatbot', ['message' => 'How can I book an appointment?'])
            ->assertOk()
            ->assertJsonStructure(['answer'])
            ->assertJsonFragment(['answer' => 'You can request an appointment through our booking page. The clinic team will confirm the date and time with you.']);
    }

    public function test_chatbot_validates_the_message(): void
    {
        $this->postJson('/chatbot', ['message' => ''])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('message');
    }
}
