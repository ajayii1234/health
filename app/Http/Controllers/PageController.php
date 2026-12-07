<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\GalleryItem;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'cmsPage' => 'home',
            'latestPosts' => BlogPost::where('published', true)->latest()->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', ['cmsPage' => 'about']);
    }

    public function solutions()
    {
        return view('pages.solutions', ['cmsPage' => 'solutions']);
    }

    public function products()
    {
        return view('pages.products', ['cmsPage' => 'products']);
    }

    public function impact()
    {
        return view('pages.impact', ['cmsPage' => 'impact']);
    }

    public function team()
    {
        return view('pages.team', ['cmsPage' => 'team']);
    }

    public function partners()
    {
        return view('pages.partners', ['cmsPage' => 'partners']);
    }

    public function gallery()
    {
        $items = GalleryItem::published()->ordered()->get();

        return view('pages.gallery', [
            'cmsPage' => 'gallery',
            'items' => $items,
            'categories' => $items->pluck('category')->filter()->unique()->values(),
        ]);
    }

    public function blog()
    {
        $posts = BlogPost::where('published', true)->latest()->get();

        return view('pages.blog', ['cmsPage' => 'blog', 'posts' => $posts]);
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::where('published', true)->where('slug', $slug)->firstOrFail();

        return view('pages.blog-post', [
            'cmsPage' => 'blog',
            'cmsMetaEnabled' => false,
            'post' => $post,
            'related' => BlogPost::where('published', true)
                ->where('id', '!=', $post->id)
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'cmsPage' => 'contact',
            'sent' => request()->boolean('sent'),
        ]);
    }

    public function privacy()
    {
        return view('pages.privacy', ['cmsPage' => 'privacy']);
    }

    public function terms()
    {
        return view('pages.terms', ['cmsPage' => 'terms']);
    }

    public function cookies()
    {
        return view('pages.cookies', ['cmsPage' => 'cookies']);
    }
}
