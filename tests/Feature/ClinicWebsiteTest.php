<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\ContentItem;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_clinic_pages_load(): void
    {
        foreach (['/', '/about', '/vision', '/facilities', '/services', '/treatments', '/doctors-and-staff', '/testimonials', '/gallery', '/contact', '/book-appointment'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_published_treatments_are_grouped_and_have_a_detail_page(): void
    {
        $treatment = ContentItem::create([
            'type' => 'treatment',
            'category' => 'Restorative treatments',
            'title' => 'Tooth-coloured fillings',
            'description' => 'Repair a small area of tooth damage after an assessment.',
            'is_published' => true,
        ]);

        $this->get('/treatments')
            ->assertOk()
            ->assertSee('Restorative treatments')
            ->assertSee('Tooth-coloured fillings');

        $this->get('/treatments/'.$treatment->id)
            ->assertOk()
            ->assertSee('Repair a small area of tooth damage after an assessment.');

        $draft = ContentItem::create([
            'type' => 'treatment',
            'category' => 'Cosmetic treatments',
            'title' => 'Draft treatment',
            'is_published' => false,
        ]);

        $this->get('/treatments/'.$draft->id)->assertNotFound();
    }

    public function test_published_services_are_grouped_and_have_a_detail_page(): void
    {
        $service = ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive and routine care',
            'title' => 'Oral health assessment',
            'description' => 'Discuss your oral health and care options with a dental professional.',
            'is_published' => true,
        ]);

        $this->get('/services')
            ->assertOk()
            ->assertSee('Oral health services')
            ->assertSee('Preventive and routine care')
            ->assertSee('Oral health assessment');

        $this->get('/services/'.$service->id)
            ->assertOk()
            ->assertSee('Discuss your oral health and care options with a dental professional.');

        $draft = ContentItem::create([
            'type' => 'service',
            'category' => 'Care for specific needs',
            'title' => 'Draft service',
            'is_published' => false,
        ]);

        $this->get('/services/'.$draft->id)->assertNotFound();
    }

    public function test_patient_can_submit_an_appointment_request_for_a_published_service(): void
    {
        $service = ContentItem::create([
            'type' => 'service',
            'title' => 'Dental consultation',
            'is_published' => true,
        ]);

        $this->post('/book-appointment', [
            'patient_name' => 'Jordan Patient',
            'patient_phone' => '+1 555 0100',
            'patient_email' => 'jordan@example.test',
            'service_id' => $service->id,
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '10:30',
            'message' => 'Please call before confirming.',
        ])->assertRedirect('/book-appointment')->assertSessionHas('success');

        $this->assertDatabaseHas('appointments', [
            'patient_name' => 'Jordan Patient',
            'service_id' => $service->id,
            'status' => 'pending',
        ]);
    }

    public function test_patient_cannot_request_an_unpublished_service(): void
    {
        $service = ContentItem::create([
            'type' => 'service',
            'title' => 'Draft service',
            'is_published' => false,
        ]);

        $this->from('/book-appointment')->post('/book-appointment', [
            'patient_name' => 'Jordan Patient',
            'patient_phone' => '+1 555 0100',
            'service_id' => $service->id,
            'preferred_date' => now()->addDay()->toDateString(),
            'preferred_time' => '10:30',
        ])->assertRedirect('/book-appointment')->assertSessionHasErrors('service_id');

        $this->assertSame(0, Appointment::count());
    }

    public function test_contact_form_stores_a_private_message(): void
    {
        $this->post('/contact', [
            'name' => 'Taylor Visitor',
            'email' => 'taylor@example.test',
            'mobile_number' => '+1 555 0100',
            'subject' => 'Clinic hours',
            'message' => 'Could you share your opening hours?',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'taylor@example.test',
            'mobile_number' => '+1 555 0100',
            'subject' => 'Clinic hours',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_shows_mobile_number_below_email(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSeeInOrder(['Email address', 'Mobile number', 'Subject']);
    }

    public function test_contact_page_shows_directions_link_and_embedded_map_for_clinic_address(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Sector 2, Central Spine, Vidyadhar Nagar, Jaipur, Jaipur Nagar Nigam Area, Rajasthan 302039')
            ->assertSee('Find us on Google Maps')
            ->assertSee('maps?q=Sector+2%2C+Central+Spine%2C+Vidyadhar+Nagar%2C+Jaipur%2C+Jaipur+Nagar+Nigam+Area%2C+Rajasthan+302039&amp;output=embed', false)
            ->assertSeeInOrder(['Find us on Google Maps', 'class="map-frame"'], false);
    }

    public function test_contact_form_accepts_submissions_without_a_mobile_number(): void
    {
        $this->post('/contact', [
            'name' => 'Taylor Visitor',
            'email' => 'taylor@example.test',
            'subject' => 'Clinic hours',
            'message' => 'Could you share your opening hours?',
        ])->assertRedirect('/contact')->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'taylor@example.test',
            'mobile_number' => null,
        ]);
    }

    public function test_admin_can_view_a_contact_message_mobile_number(): void
    {
        $admin = User::create([
            'name' => 'Clinic Admin',
            'email' => 'messages-admin@example.test',
            'password' => 'a-strong-password',
            'is_admin' => true,
        ]);
        $message = ContactMessage::create([
            'name' => 'Taylor Visitor',
            'email' => 'taylor@example.test',
            'mobile_number' => '+1 555 0100',
            'message' => 'Could you share your opening hours?',
        ]);

        $this->actingAs($admin)
            ->get('/admin/messages/'.$message->id)
            ->assertOk()
            ->assertSee('Mobile number')
            ->assertSee('+1 555 0100');
    }

    public function test_admin_routes_are_protected_and_admin_can_manage_content(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::create([
            'name' => 'Clinic Admin',
            'email' => 'admin@example.test',
            'password' => 'a-strong-password',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->get('/admin')->assertOk();
        $service = ContentItem::create([
            'type' => 'service',
            'title' => 'Dental consultation',
            'is_published' => true,
        ]);
        $this->actingAs($admin)->post('/admin/content', [
            'type' => 'staff',
            'title' => 'Clinic dentist',
            'subtitle' => 'General dentistry',
            'description' => 'A clinic team member.',
            'sort_order' => 1,
            'is_published' => '1',
            'service_ids' => [$service->id],
        ])->assertRedirect('/admin/content')->assertSessionHas('success');

        $this->assertDatabaseHas('content_items', [
            'title' => 'Clinic dentist',
            'type' => 'staff',
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('clinic_staff_services', [
            'staff_id' => ContentItem::where('title', 'Clinic dentist')->value('id'),
            'service_id' => $service->id,
        ]);
        $this->get('/doctors-and-staff')->assertSee('Dental consultation');
    }

    public function test_admin_can_create_and_publish_a_treatment(): void
    {
        $admin = User::create([
            'name' => 'Clinic Admin',
            'email' => 'treatments-admin@example.test',
            'password' => 'a-strong-password',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->post('/admin/content', [
            'type' => 'treatment',
            'category' => 'Preventive treatments',
            'title' => 'Routine cleaning',
            'description' => 'A routine appointment to discuss your oral health.',
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect('/admin/content')->assertSessionHas('success');

        $this->assertDatabaseHas('content_items', [
            'type' => 'treatment',
            'category' => 'Preventive treatments',
            'title' => 'Routine cleaning',
            'is_published' => true,
        ]);
        $this->get('/treatments')->assertSee('Routine cleaning');
    }

    public function test_admin_can_create_a_service_and_edit_services_page_copy(): void
    {
        $admin = User::create([
            'name' => 'Clinic Admin',
            'email' => 'services-admin@example.test',
            'password' => 'a-strong-password',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)->post('/admin/content', [
            'type' => 'service',
            'category' => 'Routine and preventive care',
            'title' => 'Oral health review',
            'description' => 'A sample description for this service.',
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect('/admin/content')->assertSessionHas('success');

        $this->assertDatabaseHas('content_items', [
            'type' => 'service',
            'category' => 'Routine and preventive care',
            'title' => 'Oral health review',
            'is_published' => true,
        ]);
        $this->get('/services')->assertSee('Oral health review');

        $this->from('/admin/settings/services')->put('/admin/settings/services', [
            'settings' => [
                'services_title' => 'Care and services',
                'services_intro' => 'Updated services introduction.',
                'services_note' => 'Updated clinical guidance.',
            ],
        ])->assertRedirect('/admin/settings/services')->assertSessionHas('success');

        $this->get('/services')->assertSee('Care and services');
    }

    public function test_non_admin_account_cannot_sign_in_to_admin_area(): void
    {
        User::create([
            'name' => 'Patient Account',
            'email' => 'patient@example.test',
            'password' => 'a-strong-password',
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => 'patient@example.test',
            'password' => 'a-strong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
