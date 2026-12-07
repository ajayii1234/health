<?php

namespace Tests\Feature;

use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnsubscribeTest extends TestCase
{
    use RefreshDatabase;

    public function test_unsubscribe_page_asks_for_confirmation(): void
    {
        $subscriber = Subscriber::create(['email' => 'reader@example.com', 'is_active' => true]);

        $this->get('/unsubscribe/'.$subscriber->token)
            ->assertOk()
            ->assertSee('Confirm your unsubscription')
            ->assertSee('reader@example.com');
    }

    public function test_confirming_unsubscribe_deactivates_the_subscriber(): void
    {
        $subscriber = Subscriber::create(['email' => 'reader@example.com', 'is_active' => true]);

        $this->post('/unsubscribe/'.$subscriber->token)
            ->assertOk()
            ->assertSee('You have been unsubscribed');

        $subscriber->refresh();

        $this->assertFalse($subscriber->is_active);
        $this->assertNotNull($subscriber->unsubscribed_at);
    }

    public function test_invalid_token_returns_not_found(): void
    {
        $this->get('/unsubscribe/not-a-real-token')->assertNotFound();
    }

    public function test_subscribers_receive_unique_tokens(): void
    {
        $first = Subscriber::create(['email' => 'one@example.com']);
        $second = Subscriber::create(['email' => 'two@example.com']);

        $this->assertNotSame($first->token, $second->token);
        $this->assertSame(64, strlen($first->token));
    }
}
