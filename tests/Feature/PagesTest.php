<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public static function publicPages(): array
    {
        return [
            'home' => ['/', 'Bridging Innovation. Improving Lives.'],
            'about' => ['/about', 'Vision &amp; Mission'],
            'solutions' => ['/solutions', 'Medical Device Distribution'],
            'products' => ['/products', 'MedThermo Box'],
            'gallery' => ['/gallery', 'Equipment Currently Available'],
            'impact' => ['/impact', 'IMPACT PILLARS'],
            'team' => ['/team', 'Dr. Kelechi Obi'],
            'partners' => ['/partners', 'Partnership Types'],
            'contact' => ['/contact', 'Enquiry Form'],
            'blog' => ['/blog', 'Insights'],
            'privacy' => ['/privacy', 'PRIVACY NOTICE'],
            'terms' => ['/terms', 'TERMS &amp; CONDITIONS'],
            'cookies' => ['/cookies', 'COOKIE NOTICE'],
        ];
    }

    #[DataProvider('publicPages')]
    public function test_public_page_loads(string $path): void
    {
        $this->get($path)->assertOk();
    }

    #[DataProvider('publicPages')]
    public function test_public_page_contains_expected_content(string $path, string $expected): void
    {
        $this->get($path)->assertSee($expected, false);
    }

    public function test_home_page_shows_latest_published_insights(): void
    {
        BlogPost::create([
            'title' => 'Published Insight About Monitoring',
            'excerpt' => 'Excerpt for the test post.',
            'body' => 'Body copy.',
            'published' => true,
        ]);

        BlogPost::create([
            'title' => 'Hidden Draft Insight',
            'excerpt' => 'Draft excerpt.',
            'body' => 'Body copy.',
            'published' => false,
        ]);

        $this->get('/')
            ->assertSee('Published Insight About Monitoring')
            ->assertDontSee('Hidden Draft Insight');
    }

    public function test_draft_posts_are_not_published_on_the_blog_index(): void
    {
        BlogPost::create([
            'title' => 'Visible Article',
            'excerpt' => 'Visible.',
            'body' => 'Body.',
            'published' => true,
        ]);

        BlogPost::create([
            'title' => 'Invisible Article',
            'excerpt' => 'Hidden.',
            'body' => 'Body.',
            'published' => false,
        ]);

        $this->get('/blog')
            ->assertSee('Visible Article')
            ->assertDontSee('Invisible Article');
    }

    public function test_published_post_detail_page_loads(): void
    {
        $post = BlogPost::create([
            'title' => 'Digital Health Deployment Notes',
            'excerpt' => 'Excerpt.',
            'body' => 'The body of the article.',
            'published' => true,
        ]);

        $this->get('/blog/'.$post->slug)
            ->assertOk()
            ->assertSee('Digital Health Deployment Notes')
            ->assertSee('The body of the article.');
    }

    public function test_draft_post_detail_page_returns_404(): void
    {
        $post = BlogPost::create([
            'title' => 'Unpublished Draft',
            'excerpt' => 'Excerpt.',
            'body' => 'Body.',
            'published' => false,
        ]);

        $this->get('/blog/'.$post->slug)->assertNotFound();
    }

    public function test_removed_legacy_routes_are_not_available(): void
    {
        $this->get('/projects')->assertNotFound();
        $this->get('/structure')->assertNotFound();
    }

    #[DataProvider('publicPages')]
    public function test_every_public_page_uses_the_official_logo_and_favicon(string $path): void
    {
        $this->get($path)
            ->assertSee('images/logo-mark.png', false)
            ->assertSee('images/favicon.png', false)
            ->assertDontSee('logo-mark.svg', false)
            ->assertDontSee('favicon.svg', false);
    }

    #[DataProvider('publicPages')]
    public function test_every_public_page_shows_the_whatsapp_button(string $path): void
    {
        $number = preg_replace('/\D+/', '', config('company.whatsapp'));

        $this->get($path)
            ->assertSee('class="whatsapp-fab"', false)
            ->assertSee('https://wa.me/'.$number, false)
            ->assertSee('aria-label="Chat with', false)
            ->assertSee('id="scrollTop"', false);
    }

    public function test_contact_page_renders_the_office_information_card_against_the_map(): void
    {
        $response = $this->get('/contact');

        $response->assertSee('id="map-section"', false)
            ->assertSee('class="location-wrapper"', false)
            ->assertSee('class="location-card"', false)
            ->assertSee('class="map-container"', false)
            ->assertSee('Office Information')
            ->assertSee('Get Directions')
            ->assertSee('https://www.google.com/maps?q='.urlencode(config('company.address.full')), false)
            ->assertSee('output=embed', false);

        // The four contact rows the reference layout expects, in order.
        foreach (['Address', 'Phone', 'Email', 'Working Hours'] as $label) {
            $response->assertSee('<strong>'.$label.'</strong>', false);
        }

        $response->assertSee(config('company.email'))
            ->assertSee(config('company.hours'));
    }
}
