<?php

namespace App\Http\Controllers;

use App\Mail\ContactInquiryMail;
use App\Mail\WelcomeSubscriberMail;
use App\Models\ContactSubmission;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        // Honeypot: bots fill the hidden _gotcha field.
        if ($request->filled('_gotcha')) {
            return redirect()->route('contact', ['sent' => 1]);
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'organisation' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:50'],
            'country' => ['nullable', 'string', 'max:100'],
            'organisation_type' => ['required', 'string', 'max:255'],
            'enquiry_topic' => ['required', 'string', 'max:255'],
            'facility_size' => ['nullable', 'string', 'max:100'],
            'estimated_units' => ['nullable', 'string', 'max:255'],
            'preferred_contact' => ['nullable', 'string', 'max:50'],
            'estimated_budget' => ['nullable', 'string', 'max:255'],
            'procurement_timeline' => ['nullable', 'string', 'max:255'],
            'project_details' => ['required', 'string', 'max:10000'],
            'privacy_consent' => ['required', 'accepted'],
            'marketing_consent' => ['nullable'],
        ]);

        $submission = ContactSubmission::create([
            'full_name' => $validated['full_name'],
            'organisation' => $validated['organisation'] ?? null,
            'job_title' => $validated['job_title'] ?? null,
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'country' => $validated['country'] ?? null,
            'organisation_type' => $validated['organisation_type'],
            'enquiry_topic' => $validated['enquiry_topic'],
            'facility_size' => $validated['facility_size'] ?? null,
            'estimated_units' => $validated['estimated_units'] ?? null,
            'preferred_contact' => $validated['preferred_contact'] ?? null,
            'estimated_budget' => $validated['estimated_budget'] ?? null,
            'procurement_timeline' => $validated['procurement_timeline'] ?? null,
            'project_details' => $validated['project_details'],
            'privacy_consent' => true,
            'marketing_consent' => $request->boolean('marketing_consent'),
            'ip_address' => $request->ip(),
        ]);

        // If the customer opted in to marketing, create/refresh their subscription.
        $subscriber = null;
        if ($request->boolean('marketing_consent')) {
            $subscriber = Subscriber::updateOrCreate(
                ['email' => $submission->email],
                [
                    'name' => $submission->full_name,
                    'is_active' => true,
                    'unsubscribed_at' => null,
                ]
            );
        }

        // Notify the office about the new enquiry.
        try {
            Mail::to(config('mail.from.address'))->send(new ContactInquiryMail($submission));
        } catch (\Throwable $e) {
            Log::warning('Failed to send enquiry notification email: '.$e->getMessage());
        }

        // Send the subscriber a welcome email with an unsubscribe link.
        if ($subscriber) {
            try {
                Mail::to($subscriber->email)->send(new WelcomeSubscriberMail($subscriber));
            } catch (\Throwable $e) {
                Log::warning('Failed to send welcome email: '.$e->getMessage());
            }
        }

        return redirect()
            ->route('contact', ['sent' => 1])
            ->with('success', 'Thank you! Your enquiry has been received. Our team will respond within two working days.');
    }
}
