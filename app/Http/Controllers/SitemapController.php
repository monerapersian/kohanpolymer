<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $baseUrl = rtrim(config('app.url'), '/');

        $staticPages = [
            [
                'loc' => $baseUrl . '/',
            ],
            [
                'loc' => $baseUrl . route('about', [], false),
            ],
            [
                'loc' => $baseUrl . route('products.index', [], false),
            ],
            [
                'loc' => $baseUrl . route('blog.index', [], false),
            ],
        ];

        $products = Product::query()
            ->where('status', 'published')
            ->get(['id', 'updated_at', 'published_at']);

        $blogPosts = BlogPost::query()
            ->where('status', 'published')
            ->get(['id', 'updated_at', 'published_at']);

        $dynamicPages = [];

        foreach ($products as $product) {
            $dynamicPages[] = [
                'loc' => $baseUrl . route(
                    'products.show',
                    ['product' => $product->id],
                    false
                ),
                'lastmod' => $product->updated_at?->toAtomString(),
            ];
        }

        foreach ($blogPosts as $blogPost) {
            $dynamicPages[] = [
                'loc' => $baseUrl . route(
                    'blog.show',
                    ['blogPost' => $blogPost->id],
                    false
                ),
                'lastmod' => $blogPost->updated_at?->toAtomString(),
            ];
        }

        return response()
            ->view('sitemap', [
                'pages' => array_merge($staticPages, $dynamicPages),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}