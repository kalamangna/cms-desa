<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $content = Cache::remember('sitemap_xml_content', 86400, function () {
            $posts = Post::latest()
                ->where('published_at', '<=', now())
                ->select(['slug', 'updated_at'])
                ->get();
            $announcements = collect();
            $publications = collect();

            return view('sitemap', compact('posts', 'announcements', 'publications'))->render();
        });

        return response($content, 200)
            ->header('Content-Type', 'text/xml');
    }

    public function robots()
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /admin/*\n\nSitemap: ".url('/sitemap.xml');

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
    }

    public function feed()
    {
        $siteSettings = View::shared('site_settings', []);
        $villageName = trim((string) ($siteSettings['village_name'] ?? ''));
        $channelTitle = $villageName !== '' ? "Berita Desa {$villageName}" : 'Berita Portal Resmi Desa';
        $channelDescription = $villageName !== ''
            ? "Feed berita terbaru dari Pemerintah Desa {$villageName}."
            : 'Feed berita terbaru dari Pemerintah Desa.';

        $content = Cache::remember('rss_feed_xml', 1800, function () use ($channelTitle, $channelDescription) {
            $posts = Post::with('category:id,name')
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->select(['id', 'category_id', 'title', 'slug', 'content', 'published_at', 'created_at'])
                ->take(20)
                ->get();

            return view('feed', compact('posts', 'channelTitle', 'channelDescription'))->render();
        });

        return response($content, 200)
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
