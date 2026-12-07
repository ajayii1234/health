<?php

namespace Tests\Feature;

use App\Mail\ContactInquiryMail;
use App\Mail\WelcomeSubscriberMail;
use App\Models\ContactSubmission;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EnquiryFormTest extends TestCase
{
    use RefreshDatabase;

    protected function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Dr. Ada Nwosu',
            'organisation' => 'Kurudu General Hospital',
            'job_title' => 'Head of Paediatrics',
            'email' => 'ada.nwosu@example.com',
            'phone_number' => '+2348012345678',
            'country' => 'Nigeria',
            'organisation_type' => 'Tertiary / secondary hospital',
            'enquiry_topic' => 'MedThermo Box (neonatal thermal care)',
            'facility_size' => '180 beds',
            'estimated_units' => '6 units',
            'preferred_contact' => 'Email',
            'estimated_budget' => '₦20 – ₦50 million',
            'procurement_timeline' => 'Within 3 months',
            'project_details' => 'We are equipping a new newborn unit and need thermal care plus monitoring.',
            'privacy_consent' => '1',
        ], $overrides);
    }

    public function test_enquiry_is_stored_and_redirects_with_success(): void
    {
        Mail::fake();

        $response = $this->post('/contact', $this->validPayload());

        $response->assertRedirect(route('contact', ['sent' => 1]));

        $this->assertDatabaseHas('contact_submissions', [
            'full_name' => 'Dr. Ada Nwosu',
            'email' => 'ada.nwosu@example.com',
            'organisation_type' => 'Tertiary / secondary hospital',
            'enquiry_topic' => 'MedThermo Box (neonatal thermal care)',
            'status' => 'new',
        ]);

        $submission = ContactSubmission::firstOrFail();
        $this->assertTrue($submission->privacy_consent);
        $this->assertFalse($submission->marketing_consent);
        $this->assertSame('+2348012345678', $submission->phone_number);
    }

    public function test_office_is_notified_of_each_enquiry(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload());

        Mail::assertSent(ContactInquiryMail::class, function (ContactInquiryMail $mail) {
            return $mail->submission->email === 'ada.nwosu@example.com';
        });

        Mail::assertNotSent(WelcomeSubscriberMail::class);
    }

    public function test_marketing_consent_creates_subscriber_and_sends_welcome_email(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload(['marketing_consent' => '1']));

        $this->assertDatabaseHas('subscribers', [
            'email' => 'ada.nwosu@example.com',
            'name' => 'Dr. Ada Nwosu',
            'is_active' => true,
        ]);

        Mail::assertSent(WelcomeSubscriberMail::class);

        $this->assertNotNull(Subscriber::firstOrFail()->token);
    }

    public function test_required_fields_are_validated(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', []);

        $response->assertRedirect('/contact');
        $response->assertSessionHasErrors([
            'full_name',
            'email',
            'phone_number',
            'organisation_type',
            'enquiry_topic',
            'project_details',
            'privacy_consent',
        ]);

        $this->assertDatabaseCount('contact_submissions', 0);
        Mail::assertNothingSent();
    }

    public function test_email_must_be_valid(): void
    {
        $this->from('/contact')
            ->post('/contact', $this->validPayload(['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('contact_submissions', 0);
    }

    public function test_honeypot_submissions_are_silently_rejected(): void
    {
        Mail::fake();

        $response = $this->post('/contact', $this->validPayload(['_gotcha' => 'spam-bot']));

        $response->assertRedirect(route('contact', ['sent' => 1]));

        $this->assertDatabaseCount('contact_submissions', 0);
        $this->assertDatabaseCount('subscribers', 0);
        Mail::assertNothingSent();
    }

    public function test_resubmitting_with_marketing_consent_reactivates_an_unsubscribed_subscriber(): void
    {
        Mail::fake();

        Subscriber::create([
            'email' => 'ada.nwosu@example.com',
            'is_active' => false,
            'unsubscribed_at' => now(),
        ]);

        $this->post('/contact', $this->validPayload(['marketing_consent' => '1']));

        $subscriber = Subscriber::where('email', 'ada.nwosu@example.com')->firstOrFail();

        $this->assertTrue($subscriber->is_active);
        $this->assertNull($subscriber->unsubscribed_at);
        $this->assertDatabaseCount('subscribers', 1);
    }
}
