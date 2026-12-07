<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterMail;
use App\Models\BlogPost;
use App\Models\Subscriber;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts', [
            'posts' => BlogPost::latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.post-form', ['post' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);

        BlogPost::create($validated);

        return redirect()->route('admin.posts')->with('success', 'Blog post created.');
    }

    public function edit(int $id)
    {
        return view('admin.post-form', [
            'post' => BlogPost::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $post = BlogPost::findOrFail($id);
        $validated = $this->validatePost($request, $post);

        $post->update($validated);

        return redirect()->route('admin.posts')->with('success', 'Blog post updated.');
    }

    public function destroy(int $id)
    {
        BlogPost::findOrFail($id)->delete();

        return back()->with('success', 'Blog post deleted.');
    }

    public function sendAsNewsletter(Request $request, int $id)
    {
        $post = BlogPost::findOrFail($id);

        $subscribers = Subscriber::where('is_active', true)->get();

        if ($subscribers->isEmpty()) {
            return back()->with('error', 'There are no active subscribers to send to yet.');
        }

        $message = "{$post->excerpt}\n\nRead the full post here: ".route('blog');
        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterMail(
                    $subscriber,
                    'New Update: '.$post->title,
                    $message,
                ));
                $sent++;
            } catch (\Throwable $e) {
                $failed++;
                Log::warning("Newsletter failed for {$subscriber->email}: ".$e->getMessage());
            }
        }

        return back()->with(
            'success',
            "Update sent to {$sent} subscriber(s)".($failed > 0 ? ", {$failed} failed." : '.')
        );
    }

    protected function validatePost(Request $request, ?BlogPost $post = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'],
            'published' => ['nullable'],
        ]);

        $imageUrl = $validated['image_url'] ?? null;

        if ($request->hasFile('image_file')) {
            $imageUrl = Media::store($request->file('image_file'), 'posts');
        }

        return [
            'title' => $validated['title'],
            'slug' => $post?->slug ?? Str::slug($validated['title']).'-'.Str::lower(Str::random(5)),
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'image_url' => $imageUrl,
            'published' => $request->boolean('published'),
        ];
    }
}
