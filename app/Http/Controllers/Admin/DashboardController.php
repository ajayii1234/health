<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactSubmission;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalContacts' => ContactSubmission::count(),
            'newContacts' => ContactSubmission::where('status', 'new')->count(),
            'totalSubscribers' => Subscriber::count(),
            'activeSubscribers' => Subscriber::where('is_active', true)->count(),
            'totalPosts' => BlogPost::count(),
            'recentContacts' => ContactSubmission::latest()->take(5)->get(),
            'topTopics' => ContactSubmission::query()
                ->selectRaw('enquiry_topic, count(*) as total')
                ->groupBy('enquiry_topic')
                ->orderByDesc('total')
                ->take(5)
                ->get(),
        ]);
    }

    public function contacts(Request $request)
    {
        $query = ContactSubmission::query();

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($builder) use ($q) {
                $builder->where('full_name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('organisation', 'like', "%{$q}%")
                    ->orWhere('enquiry_topic', 'like', "%{$q}%")
                    ->orWhere('organisation_type', 'like', "%{$q}%")
                    ->orWhere('country', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.contacts', [
            'contacts' => $query->latest()->paginate(20)->withQueryString(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function showContact(int $id)
    {
        $contact = ContactSubmission::findOrFail($id);

        return view('admin.contact-show', [
            'contact' => $contact,
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateContactStatus(Request $request, int $id)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:new,in-progress,closed'],
        ]);

        $contact = ContactSubmission::findOrFail($id);
        $contact->update([
            'status' => $validated['status'],
            'handled_at' => $validated['status'] === 'new' ? null : now(),
        ]);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function deleteContact(int $id)
    {
        ContactSubmission::findOrFail($id)->delete();

        return redirect()->route('admin.contacts')->with('success', 'Enquiry deleted.');
    }

    public function subscribers(Request $request)
    {
        $query = Subscriber::query();

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($builder) use ($q) {
                $builder->where('email', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        return view('admin.subscribers', [
            'subscribers' => $query->latest()->paginate(20)->withQueryString(),
        ]);
    }

    public function toggleSubscriber(int $id)
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update([
            'is_active' => ! $subscriber->is_active,
            'unsubscribed_at' => $subscriber->is_active ? now() : null,
        ]);

        return back()->with('success', 'Subscriber status updated.');
    }

    public function deleteSubscriber(int $id)
    {
        Subscriber::findOrFail($id)->delete();

        return back()->with('success', 'Subscriber deleted.');
    }

    /**
     * The enquiry pipeline states an enquiry can move through.
     */
    public const STATUSES = [
        'new' => 'New',
        'in-progress' => 'In progress',
        'closed' => 'Closed',
    ];
}
