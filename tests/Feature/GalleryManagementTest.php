<?php

namespace Tests\Feature;

use App\Models\ContentItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_manager_redirects_guests_to_admin_login(): void
    {
        $this->get(route('admin.gallery.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_gallery_manager_lists_only_gallery_items(): void
    {
        $admin = $this->createAdmin();
        ContentItem::create([
            'type' => 'gallery',
            'title' => 'Reception area',
            'sort_order' => 1,
            'image_path' => 'clinic/reception.jpg',
            'is_published' => true,
        ]);
        ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive care',
            'title' => 'Dental examination',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.gallery.index'))
            ->assertOk()
            ->assertSee('Reception area')
            ->assertDontSee('Dental examination');
    }

    public function test_admin_can_view_a_gallery_form_with_the_requested_fields(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->get(route('admin.gallery.create'))
            ->assertOk()
            ->assertSee('Image title')
            ->assertSee('Display order')
            ->assertSee('Short description');
    }

    public function test_admin_can_add_gallery_image_and_publish_it_on_the_public_page(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $earlierImagePath = $this->pngUpload('earlier.png')->store('clinic', 'public');
        ContentItem::create([
            'type' => 'gallery',
            'title' => 'Earlier lobby image',
            'sort_order' => 1,
            'image_path' => $earlierImagePath,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.gallery.store'), [
                'title' => 'Clinic reception',
                'sort_order' => 2,
                'description' => 'A welcoming space for our patients.',
                'image' => $this->pngUpload(),
            ])
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHas('success');

        $item = ContentItem::query()->where('title', 'Clinic reception')->firstOrFail();
        $this->assertSame('gallery', $item->type);
        $this->assertSame(2, $item->sort_order);
        $this->assertSame('A welcoming space for our patients.', $item->description);
        $this->assertTrue($item->is_published);
        $this->assertSame('Clinic reception', $item->image_alt);
        Storage::disk('public')->assertExists($item->image_path);

        $this->get('/gallery')
            ->assertOk()
            ->assertSeeInOrder(['Earlier lobby image', 'Clinic reception'])
            ->assertSee('A welcoming space for our patients.');
    }

    public function test_admin_can_update_gallery_details_and_replace_the_image(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $oldImagePath = $this->pngUpload('old-gallery.png')->store('clinic', 'public');
        $item = ContentItem::create([
            'type' => 'gallery',
            'title' => 'Old title',
            'sort_order' => 1,
            'description' => 'Old description',
            'image_path' => $oldImagePath,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $item), [
                'title' => 'Updated title',
                'sort_order' => 4,
                'description' => 'Updated short description.',
                'image' => $this->pngUpload('updated-gallery.png'),
            ])
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHas('success');

        $item->refresh();
        $this->assertSame('Updated title', $item->title);
        $this->assertSame(4, $item->sort_order);
        $this->assertSame('Updated short description.', $item->description);
        $this->assertNotSame($oldImagePath, $item->image_path);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($item->image_path);
    }

    public function test_admin_can_update_gallery_details_without_replacing_the_image(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $imagePath = $this->pngUpload()->store('clinic', 'public');
        $item = ContentItem::create([
            'type' => 'gallery',
            'title' => 'Clinic room',
            'sort_order' => 1,
            'image_path' => $imagePath,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $item), [
                'title' => 'Updated clinic room',
                'sort_order' => 3,
                'description' => 'A refreshed description.',
            ])
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHas('success');

        $item->refresh();
        $this->assertSame('Updated clinic room', $item->title);
        $this->assertSame($imagePath, $item->image_path);
        Storage::disk('public')->assertExists($imagePath);
    }

    public function test_gallery_creation_rejects_missing_required_fields_and_non_images(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->from(route('admin.gallery.create'))
            ->post(route('admin.gallery.store'), [
                'title' => '',
                'sort_order' => '',
                'description' => 'A description',
                'image' => UploadedFile::fake()->createWithContent('not-an-image.txt', 'not an image'),
            ])
            ->assertRedirect(route('admin.gallery.create'))
            ->assertSessionHasErrors(['title', 'sort_order', 'image']);

        $this->assertDatabaseMissing('content_items', ['type' => 'gallery']);
    }

    public function test_gallery_manager_does_not_allow_editing_non_gallery_content(): void
    {
        $admin = $this->createAdmin();
        $service = ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive care',
            'title' => 'Dental examination',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.gallery.edit', $service))
            ->assertNotFound();
    }

    public function test_gallery_manager_cannot_update_non_gallery_content(): void
    {
        $admin = $this->createAdmin();
        $service = ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive care',
            'title' => 'Dental examination',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.gallery.update', $service), [])
            ->assertNotFound();

        $this->assertSame('service', $service->fresh()->type);
    }

    public function test_gallery_manager_cannot_delete_non_gallery_content(): void
    {
        $admin = $this->createAdmin();
        $service = ContentItem::create([
            'type' => 'service',
            'category' => 'Preventive care',
            'title' => 'Dental examination',
            'sort_order' => 1,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $service))
            ->assertNotFound();

        $this->assertModelExists($service->fresh());
    }

    public function test_admin_can_delete_gallery_image_and_its_file(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $imagePath = $this->pngUpload()->store('clinic', 'public');
        $item = ContentItem::create([
            'type' => 'gallery',
            'title' => 'Old clinic room',
            'sort_order' => 1,
            'image_path' => $imagePath,
            'is_published' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.gallery.destroy', $item))
            ->assertRedirect(route('admin.gallery.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('content_items', ['id' => $item->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Gallery Admin',
            'email' => 'gallery-admin@example.test',
            'password' => 'a-strong-password',
            'is_admin' => true,
        ]);
    }

    private function pngUpload(string $name = 'gallery.png'): UploadedFile
    {
        $contents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVQIHWP4z8DwHwAFgAI/ScL6WQAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $contents);
    }
}
