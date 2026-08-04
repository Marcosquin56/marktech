<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = collect([
            ['loc' => route('products.index'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('pc-builder.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.2'],
            ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.2'],
        ]);

        $urls = $urls
            ->concat(
                Category::all()->map(fn (Category $category) => [
                    'loc' => route('products.index', ['category' => $category->slug]),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ])
            )
            ->concat(
                Product::query()->active()->get()->map(fn (Product $product) => [
                    'loc' => route('products.show', $product),
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                    'lastmod' => $product->updated_at->toAtomString(),
                ])
            );

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)->header('Content-Type', 'text/xml');
    }
}
