<?php

declare(strict_types=1);

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Post;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function home(): View
    {
        $posts = Post::published()->latest('published_at')->take(3)->get();

        return view('marketing.home', compact('posts'));
    }

    public function pricing(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('price_cents')->get();

        return view('marketing.pricing', compact('plans'));
    }

    public function offers(): View
    {
        return view('marketing.offers');
    }

    public function about(): View
    {
        return view('marketing.about');
    }

    public function blogIndex(): View
    {
        $posts = Post::published()->latest('published_at')->paginate(9);

        return view('marketing.blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('marketing.blog.show', compact('post'));
    }
}
