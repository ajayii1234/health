<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\GalleryItem;
use App\Models\Page;
use Database\Seeders\CmsSeeder;
use Database\Seeders\GallerySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class GalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CmsSeeder::class);
    }

    protected function adminSession(): array
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'gallery@example.com'],
            ['name' => 'Gallery Admin', 'password' => bcrypt('secret-password')]
        );

        return ['admin_id' => $admin->id, 'admin_name' => $admin->name];
    }

    public function test_the_gallery_page_is_listed_on_the_website(): void
    {
        $this->get('/gallery')->assertOk()->assertSee('Gallery', false);

        $this->get('/')->assertSee(route('gallery'), false);
    }

    public function test_gallery_page_shows_published_equipment_with_its_category(): void
    {
        GalleryItem::create([
            'title' => 'Multi-Parameter Patient Monitor',
            'category' => 'Patient Monitoring',
            'description' => 'Bedside vital-signs surveillance.',
            'image' => 'images/site/equipment/patient-monitor.jpg',
            'is_published' => true,
        ]);

        GalleryItem::create([
            'title' => 'Hidden Ventilator',
            'category' => 'Critical Care',
            'image' => 'images/site/equipment/icu-monitoring.jpg',
            'is_published' => false,
        ]);

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Multi-Parameter Patient Monitor')
            ->assertSee('Patient Monitoring')
            ->assertSee('images/site/equipment/patient-monitor.jpg', false)
            ->assertDontSee('Hidden Ventilator');
    }

    public function test_hidden_equipment_is_removed_from_the_public_page(): void
    {
        $item = GalleryItem::create([
            'title' => 'Oxygen Cylinders',
            'category' => 'Medical Gas & Infrastructure',
            'image' => 'images/site/equipment/oxygen-cylinders.jpg',
            'is_published' => true,
        ]);

        $this->get('/gallery')->assertSee('Oxygen Cylinders');

        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.toggle', $item))
            ->assertRedirect();

        $this->assertFalse($item->fresh()->is_published);
        $this->get('/gallery')->assertDontSee('Oxygen Cylinders');
    }

    public function test_empty_gallery_shows_the_placeholder_message(): void
    {
        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Equipment photographs are being updated');
    }

    public function test_admin_can_add_equipment_with_a_full_cloud_url(): void
    {
        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.store'), [
                'title' => 'Digital X-Ray Room',
                'category' => 'Diagnostic Imaging',
                'description' => 'Radiography room fit-out.',
                'image_url' => 'https://cdn.example.com/equipment/xray-room.jpg',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $item = GalleryItem::where('title', 'Digital X-Ray Room')->firstOrFail();

        $this->assertSame('https://cdn.example.com/equipment/xray-room.jpg', $item->image);
        $this->assertSame(GalleryItem::max('sort_order'), $item->sort_order);
        $this->get('/gallery')->assertSee('https://cdn.example.com/equipment/xray-room.jpg', false);
    }

    public function test_admin_can_add_equipment_by_uploading_a_photo(): void
    {
        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.store'), [
                'title' => 'Laboratory Microscope',
                'category' => 'Laboratory',
                'image_file' => UploadedFile::fake()->image('microscope.jpg', 900, 600),
                'is_published' => '1',
            ])
            ->assertRedirect();

        $item = GalleryItem::where('title', 'Laboratory Microscope')->firstOrFail();

        $this->assertStringStartsWith('uploads/gallery/', $item->image);
        $this->assertFileExists(public_path($item->image));

        @unlink(public_path($item->image));
    }

    public function test_an_item_needs_a_photo_from_either_source(): void
    {
        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.store'), [
                'title' => 'Unnamed Device',
                'is_published' => '1',
            ])
            ->assertSessionHasErrors('image_url');

        $this->assertSame(0, GalleryItem::count());
    }

    public function test_a_non_url_image_value_is_rejected(): void
    {
        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.store'), [
                'title' => 'Bad Path Device',
                'image_url' => 'some/local/file.jpg',
            ])
            ->assertSessionHasErrors('image_url');

        $this->assertSame(0, GalleryItem::count());
    }

    public function test_admin_can_edit_an_item_and_swap_the_photo(): void
    {
        $item = GalleryItem::create([
            'title' => 'Old Title',
            'category' => 'Critical Care',
            'image' => 'images/site/equipment/icu-bed.jpg',
            'is_published' => true,
        ]);

        $this->withSession($this->adminSession())
            ->put(route('admin.gallery.update', $item), [
                'title' => 'Critical Care Bed',
                'category' => 'Critical Care',
                'description' => 'Electric ICU bed with position control.',
                'image_url' => 'images/site/equipment/hospital-ward.jpg',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.gallery'));

        $item->refresh();

        $this->assertSame('Critical Care Bed', $item->title);
        $this->assertSame('images/site/equipment/hospital-ward.jpg', $item->image);
    }

    public function test_image_url_is_kept_when_the_edit_form_leaves_it_alone(): void
    {
        $item = GalleryItem::create([
            'title' => 'Infusion Pump',
            'image' => 'https://cdn.example.com/pumps/infusion.jpg',
            'is_published' => true,
        ]);

        $this->withSession($this->adminSession())
            ->put(route('admin.gallery.update', $item), [
                'title' => 'Infusion & Syringe Pumps',
                'is_published' => '1',
            ])
            ->assertRedirect();

        $this->assertSame('https://cdn.example.com/pumps/infusion.jpg', $item->fresh()->image);
    }

    public function test_admin_can_delete_an_item(): void
    {
        $item = GalleryItem::create([
            'title' => 'Temporary Device',
            'image' => 'images/site/equipment/mri-scanner.jpg',
            'is_published' => true,
        ]);

        $this->withSession($this->adminSession())
            ->delete(route('admin.gallery.destroy', $item))
            ->assertRedirect();

        $this->assertDatabaseMissing('gallery_items', ['id' => $item->id]);
    }

    public function test_admin_can_reorder_items(): void
    {
        $first = GalleryItem::create(['title' => 'First', 'image' => 'images/site/equipment/icu-bed.jpg', 'sort_order' => 1]);
        $second = GalleryItem::create(['title' => 'Second', 'image' => 'images/site/equipment/icu-monitoring.jpg', 'sort_order' => 2]);

        $this->withSession($this->adminSession())
            ->post(route('admin.gallery.move', $second), ['direction' => 'up'])
            ->assertRedirect();

        $this->assertSame(1, $second->fresh()->sort_order);
        $this->assertSame(2, $first->fresh()->sort_order);
    }

    public function test_gallery_management_requires_an_admin_login(): void
    {
        $this->get(route('admin.gallery'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.gallery.store'), ['title' => 'Sneaky'])->assertRedirect(route('admin.login'));
    }

    public function test_the_admin_editor_lists_every_item_with_upload_and_url_fields(): void
    {
        GalleryItem::create([
            'title' => 'Neonatal Incubator',
            'category' => 'Maternal & Newborn Care',
            'image' => 'images/site/equipment/neonatal-incubator.jpg',
            'is_published' => true,
        ]);

        $this->withSession($this->adminSession())
            ->get(route('admin.gallery'))
            ->assertOk()
            ->assertSee('Neonatal Incubator')
            ->assertSee('Upload a photo')
            ->assertSee('Or paste the full image URL');

        $item = GalleryItem::firstOrFail();

        $this->withSession($this->adminSession())
            ->get(route('admin.gallery.edit', $item))
            ->assertOk()
            ->assertSee('Upload a replacement photo')
            ->assertSee('images/site/equipment/neonatal-incubator.jpg', false);
    }

    public function test_the_seeded_gallery_photos_exist_on_disk(): void
    {
        $this->seed(GallerySeeder::class);

        $this->assertSame(count(GallerySeeder::ITEMS), GalleryItem::count());

        foreach (GalleryItem::all() as $item) {
            $this->assertFileExists(public_path($item->image), "Missing gallery photo: {$item->image}");
        }
    }

    public function test_the_gallery_page_copy_is_editable_from_the_cms(): void
    {
        $this->assertSame(13, Page::count());

        $page = Page::where('slug', 'gallery')->firstOrFail();
        $block = $page->blocks()->where('key', 'gallery_heading')->firstOrFail();

        $this->withSession($this->adminSession())
            ->put(route('admin.pages.blocks.update', [$page, $block]), [
                'label' => $block->label,
                'type' => $block->type,
                'group' => $block->group,
                'value' => 'Equipment In Stock & On Order',
            ])
            ->assertRedirect();

        $this->get('/gallery')->assertSee('Equipment In Stock & On Order', false);
    }
}
