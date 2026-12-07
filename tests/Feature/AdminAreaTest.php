<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BlogPost;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('secret-password'),
        ]);
    }

    protected function enquiry(array $overrides = []): ContactSubmission
    {
        return ContactSubmission::create(array_merge([
            'full_name' => 'Dr. Ada Nwosu',
            'organisation' => 'Kurudu General Hospital',
            'email' => 'ada.nwosu@example.com',
            'phone_number' => '+2348012345678',
            'organisation_type' => 'Tertiary / secondary hospital',
            'enquiry_topic' => 'MedThermo Box (neonatal thermal care)',
            'project_details' => 'Equipping a newborn unit.',
            'privacy_consent' => true,
        ], $overrides));
    }

    public static function protectedPaths(): array
    {
        return [['/admin'], ['/admin/contacts'], ['/admin/subscribers'], ['/admin/newsletter'], ['/admin/posts']];
    }

    #[DataProvider('protectedPaths')]
    public function test_admin_pages_require_authentication(string $path): void
    {
        $this->get($path)->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_with_valid_credentials(): void
    {
        $this->admin();

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertSame(1, session('admin_id'));
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $this->admin();

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertNull(session('admin_id'));
    }

    public function test_authenticated_admin_sees_the_enquiry_pipeline(): void
    {
        $this->admin();
        $this->enquiry();

        $this->actingAsAdmin()
            ->get('/admin')
            ->assertOk()
            ->assertSee('Awaiting Response')
            ->assertSee('Dr. Ada Nwosu');
    }

    public function test_admin_can_view_an_enquiry_detail_page(): void
    {
        $this->admin();
        $contact = $this->enquiry();

        $this->actingAsAdmin()
            ->get('/admin/contacts/'.$contact->id)
            ->assertOk()
            ->assertSee('MedThermo Box (neonatal thermal care)')
            ->assertSee('Equipping a newborn unit.');
    }

    public function test_admin_can_move_an_enquiry_through_the_pipeline(): void
    {
        $this->admin();
        $contact = $this->enquiry();

        $this->actingAsAdmin()
            ->post('/admin/contacts/'.$contact->id.'/status', ['status' => 'in-progress'])
            ->assertRedirect();

        $contact->refresh();
        $this->assertSame('in-progress', $contact->status);
        $this->assertNotNull($contact->handled_at);

        $this->actingAsAdmin()
            ->post('/admin/contacts/'.$contact->id.'/status', ['status' => 'new'])
            ->assertRedirect();

        $contact->refresh();
        $this->assertSame('new', $contact->status);
        $this->assertNull($contact->handled_at);
    }

    public function test_invalid_pipeline_status_is_rejected(): void
    {
        $this->admin();
        $contact = $this->enquiry();

        $this->actingAsAdmin()
            ->post('/admin/contacts/'.$contact->id.'/status', ['status' => 'deleted'])
            ->assertSessionHasErrors('status');

        $this->assertSame('new', $contact->fresh()->status);
    }

    public function test_admin_can_filter_enquiries_by_status(): void
    {
        $this->admin();
        $this->enquiry(['full_name' => 'New Enquiry Person']);
        $this->enquiry(['full_name' => 'Closed Enquiry Person', 'status' => 'closed']);

        $this->actingAsAdmin()
            ->get('/admin/contacts?status=closed')
            ->assertOk()
            ->assertSee('Closed Enquiry Person')
            ->assertDontSee('New Enquiry Person');
    }

    public function test_admin_can_publish_an_insight_post(): void
    {
        $this->admin();

        $this->actingAsAdmin()->post('/admin/posts', [
            'title' => 'New Monitoring Guidance',
            'excerpt' => 'Short summary.',
            'body' => 'Full article body.',
            'published' => '1',
        ])->assertRedirect(route('admin.posts'));

        $this->assertDatabaseHas('blog_posts', [
            'title' => 'New Monitoring Guidance',
            'published' => true,
        ]);

        $this->assertNotEmpty(BlogPost::firstOrFail()->slug);
    }

    public function test_admin_can_log_out(): void
    {
        $this->admin();

        $this->withSession(['admin_id' => 1, 'admin_name' => 'Test Admin'])
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertNull(session('admin_id'));
    }

    protected function actingAsAdmin()
    {
        return $this->withSession(['admin_id' => 1, 'admin_name' => 'Test Admin']);
    }
}
