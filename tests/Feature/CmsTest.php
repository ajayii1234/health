<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Page;
use App\Models\PageBlock;
use Database\Seeders\CmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CmsTest extends TestCase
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
            ['email' => 'cms@example.com'],
            ['name' => 'CMS Admin', 'password' => bcrypt('secret-password')]
        );

        return ['admin_id' => $admin->id, 'admin_name' => $admin->name];
    }

    protected function block(string $slug, string $key): PageBlock
    {
        $page = Page::where('slug', $slug)->firstOrFail();

        return $page->blocks()->where('key', $key)->firstOrFail();
    }

    public function test_cms_pages_are_seeded_with_the_site_content(): void
    {
        $this->assertSame(13, Page::count());
        $this->assertGreaterThan(100, PageBlock::count());
        $this->assertNotNull(Page::where('slug', 'home')->first());
        $this->assertSame('images/site/doctor-tablet.jpg', $this->block('home', 'hero_1_image')->value);
    }

    public function test_admin_can_view_the_pages_manager_and_editor(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();

        $this->withSession($this->adminSession())
            ->get(route('admin.pages'))
            ->assertOk()
            ->assertSee('Pages &amp; Content', false);

        $this->withSession($this->adminSession())
            ->get(route('admin.pages.edit', $page))
            ->assertOk()
            ->assertSee('Hero slide 1 heading')
            ->assertSee('Upload an image');
    }

    public function test_admin_can_update_page_seo_fields(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();

        $this->withSession($this->adminSession())
            ->put(route('admin.pages.update', $page), [
                'title' => 'Home',
                'meta_title' => 'Ebukamgor MedTech | Care Technology For Nigeria',
                'meta_description' => 'Updated description for search engines.',
            ])
            ->assertRedirect();

        $this->get('/')
            ->assertSee('<title>Ebukamgor MedTech | Care Technology For Nigeria</title>', false)
            ->assertSee('Updated description for search engines.');
    }

    public function test_editing_a_block_updates_the_public_page(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $block = $this->block('home', 'hero_1_tag');

        $this->withSession($this->adminSession())
            ->put(route('admin.pages.blocks.update', [$page, $block]), [
                'label' => $block->label,
                'type' => 'text',
                'group' => $block->group,
                'value' => 'NIGERIAN CLINICIANS. GLOBAL STANDARD.',
            ])
            ->assertRedirect();

        $this->get('/')->assertSee('NIGERIAN CLINICIANS. GLOBAL STANDARD.');
    }

    public function test_image_block_accepts_a_full_cloud_url(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $block = $this->block('home', 'hero_1_image');

        $this->withSession($this->adminSession())
            ->put(route('admin.pages.blocks.update', [$page, $block]), [
                'label' => $block->label,
                'type' => 'image',
                'group' => $block->group,
                'value' => 'https://cdn.example.com/hero-clinician.jpg',
            ])
            ->assertRedirect();

        $this->assertSame('https://cdn.example.com/hero-clinician.jpg', $block->fresh()->value);
        $this->get('/')->assertSee('https://cdn.example.com/hero-clinician.jpg', false);
    }

    public function test_image_block_accepts_an_uploaded_file(): void
    {
        $page = Page::where('slug', 'team')->firstOrFail();
        $block = $this->block('team', 'member_1_image');

        $response = $this->withSession($this->adminSession())
            ->post(route('admin.pages.blocks.update', [$page, $block]), [
                '_method' => 'PUT',
                'label' => $block->label,
                'type' => 'image',
                'group' => $block->group,
                'image_file' => UploadedFile::fake()->image('founder.jpg', 600, 800),
            ]);

        $response->assertRedirect();

        $value = $block->fresh()->value;
        $this->assertStringStartsWith('uploads/cms/', $value);
        $this->assertFileExists(public_path($value));

        @unlink(public_path($value));
    }

    public function test_admin_can_add_and_delete_their_own_content_block(): void
    {
        $page = Page::where('slug', 'about')->firstOrFail();

        $this->withSession($this->adminSession())
            ->post(route('admin.pages.blocks.store', $page), [
                'label' => 'New Abuja clinic',
                'type' => 'text',
                'value' => 'Our new clinic opens in Abuja this December.',
            ])
            ->assertRedirect();

        $this->get('/about')->assertSee('New Abuja clinic')->assertSee('Our new clinic opens in Abuja this December.');

        $custom = $page->blocks()->where('is_custom', true)->firstOrFail();

        $this->withSession($this->adminSession())
            ->delete(route('admin.pages.blocks.destroy', [$page, $custom]))
            ->assertRedirect();

        $this->get('/about')->assertDontSee('New Abuja clinic');
    }

    public function test_clearing_a_built_in_block_hides_it_but_keeps_the_field(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $block = $this->block('home', 'hero_1_tag');

        $this->withSession($this->adminSession())
            ->delete(route('admin.pages.blocks.destroy', [$page, $block]))
            ->assertRedirect();

        $this->assertSame('', $block->fresh()->value);
        $this->assertNotNull($page->blocks()->where('key', 'hero_1_tag')->first());
        $this->get('/')->assertDontSee('BRIDGING INNOVATION. IMPROVING LIVES.');
    }

    public function test_restore_brings_back_the_original_copy(): void
    {
        $page = Page::where('slug', 'home')->firstOrFail();
        $block = $this->block('home', 'hero_1_tag');
        $block->update(['value' => 'Changed copy']);

        $this->withSession($this->adminSession())
            ->post(route('admin.pages.restore', $page))
            ->assertRedirect();

        $this->assertSame('BRIDGING INNOVATION. IMPROVING LIVES.', $block->fresh()->value);
    }

    public function test_public_pages_use_the_nigerian_healthcare_photography(): void
    {
        $this->get('/')
            ->assertSee('images/site/doctor-tablet.jpg', false)
            ->assertSee('images/site/newborn-care.jpg', false);

        $this->assertFileExists(public_path('images/site/doctor-tablet.jpg'));
        $this->assertFileExists(public_path('images/site/newborn-care.jpg'));
    }

    public function test_team_page_shows_the_leadership_photographs(): void
    {
        $photos = [
            'images/site/team/kelechi-obi.png',
            'images/site/team/reuben-okwunjo.png',
            'images/site/team/emmanuel-tunde.png',
            'images/site/team/taslimah-adeogun.png',
        ];

        $response = $this->get('/team');

        foreach ($photos as $photo) {
            $response->assertSee($photo, false);
            $this->assertFileExists(public_path($photo));
        }

        $this->get('/team')
            ->assertSee('Dr. Kelechi Obi, MBBS, MPH', false)
            ->assertDontSee('MPH (in-view)', false);
    }

    public function test_contact_details_are_published_on_every_public_page(): void
    {
        foreach (['/', '/contact', '/team', '/partners'] as $path) {
            $this->get($path)
                ->assertSee('+234 703 566 3653', false)
                ->assertSee('info@ebukamgormedtech.com.ng', false)
                ->assertSee('wa.me/2347035663653', false);
        }
    }
}
