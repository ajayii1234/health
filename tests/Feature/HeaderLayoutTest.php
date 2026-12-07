<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The wide navigation (logo lockup + nine links + demo CTA) is wider than a
 * laptop-width container, so it only fits because every part of the bar scales
 * with the viewport between two visible sizes. These tests pin the two things
 * that silently break that: a gap between the drawer breakpoint and the wide-nav
 * breakpoint, and wide-nav rules that are not scoped to the public header (the
 * admin area loads brand.css too and has its own <nav>).
 */
class HeaderLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function wideNavigationBlock(): string
    {
        $brand = file_get_contents(public_path('css/brand.css'));

        preg_match('/@media\s*\(\s*min-width\s*:\s*([\d.]+)px\s*\)\s*\{(.*?)\n\}\n/s', $brand, $matches);

        $this->assertNotEmpty($matches, 'brand.css no longer has a min-width block for the wide navigation.');

        return $matches[2];
    }

    public function test_the_drawer_and_wide_navigation_breakpoints_leave_no_gap(): void
    {
        $responsive = file_get_contents(public_path('css/responsive.css'));
        $brand = file_get_contents(public_path('css/brand.css'));

        preg_match('/@media\s*\(\s*max-width\s*:\s*([\d.]+)px\s*\)/', $responsive, $drawer);
        preg_match('/@media\s*\(\s*min-width\s*:\s*([\d.]+)px\s*\)/', $brand, $wide);

        $this->assertNotEmpty($drawer, 'responsive.css no longer switches the header to the drawer.');
        $this->assertNotEmpty($wide, 'brand.css no longer scales the wide navigation.');

        // Both conditions must meet at the same value: a viewport between them
        // matches neither and falls back to the un-scaled desktop bar, which
        // overflows the pill.
        $this->assertSame(
            $drawer[1],
            $wide[1],
            'The drawer breakpoint and the wide-navigation breakpoint must be the same value.'
        );
    }

    public function test_wide_navigation_rules_are_scoped_to_the_public_header(): void
    {
        // Comments also sit in front of a rule, so strip them before splitting
        // the block into selectors.
        $body = preg_replace('!/\*.*?\*/!s', '', $this->wideNavigationBlock());

        preg_match_all('/([^{}]+)\{/', $body, $matches);

        $selectors = array_filter(array_map('trim', $matches[1]));

        $this->assertNotEmpty($selectors, 'The wide-navigation block has no rules.');

        foreach ($selectors as $selector) {
            if (! preg_match('/\b(nav|menu|quote|logo|header-buttons)\b/', $selector)) {
                continue;
            }

            $this->assertStringStartsWith(
                '#header',
                $selector,
                'Header bar rules must be scoped to #header so the admin area cannot inherit them.'
            );
        }
    }

    public function test_public_header_renders_every_top_level_link_and_the_demo_cta(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('id="header"', false)
            ->assertSee('class="mobile-toggle"', false)
            ->assertSee('Request a Demo');

        foreach (['Home', 'About', 'Solutions', 'Products', 'Impact', 'Team', 'Partners', 'Insights', 'Contact'] as $label) {
            $response->assertSee('>'.$label.'</a>', false);
        }
    }
}
