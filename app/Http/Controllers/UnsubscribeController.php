<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class UnsubscribeController extends Controller
{
    public function show(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->first();

        if (! $subscriber) {
            abort(404, 'Invalid or expired unsubscribe link.');
        }

        return view('unsubscribe', [
            'subscriber' => $subscriber,
        ]);
    }

    public function confirm(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->first();

        if (! $subscriber) {
            abort(404, 'Invalid or expired unsubscribe link.');
        }

        $subscriber->update([
            'is_active' => false,
            'unsubscribed_at' => now(),
        ]);

        return view('unsubscribe', [
            'subscriber' => $subscriber,
            'unsubscribed' => true,
        ]);
    }
}
