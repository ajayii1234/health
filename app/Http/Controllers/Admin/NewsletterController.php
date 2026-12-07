<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterMail;
use App\Models\BlogPost;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function show()
    {
        return view('admin.newsletter', [
            'posts' => BlogPost::latest()->get(),
            'activeSubscribers' => Subscriber::where('is_active', true)->count(),
        ]);
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:20000'],
        ]);

        $subscribers = Subscriber::where('is_active', true)->get();

        if ($subscribers->isEmpty()) {
            return back()->with('error', 'There are no active subscribers to send to yet.');
        }

        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterMail(
                    $subscriber,
                    $validated['subject'],
                    $validated['message'],
                ));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning("Newsletter failed for {$subscriber->email}: ".$e->getMessage());
            }
        }

        return back()->with(
            'success',
            "Newsletter sent to {$sent} subscriber(s)".($failed > 0 ? ", {$failed} failed." : '.')
        );
    }
}
