<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemap = url('/sitemap.xml');
        $body = <<<TXT
User-agent: *
Allow: /
Disallow: /audit
Disallow: /storage/

Sitemap: {$sitemap}

TXT;

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('markets'), 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('services.index'), 'changefreq' => 'weekly', 'priority' => '0.9'],
        ];

        foreach (config('vintexora.services') as $service) {
            $urls[] = [
                'loc' => route('services.show', $service['slug']),
                'changefreq' => 'weekly',
                'priority' => '0.85',
            ];
        }

        foreach (config('catalog.more_services') as $s) {
            $urls[] = ['loc' => route('services.show', $s['slug']), 'changefreq' => 'weekly', 'priority' => '0.85'];
        }
        foreach (['pricing', 'how', 'technologies', 'hire.index', 'industries.index'] as $name) {
            $urls[] = ['loc' => route($name), 'changefreq' => 'monthly', 'priority' => '0.8'];
        }
        foreach (['terms', 'cookies'] as $name) {
            $urls[] = ['loc' => route($name), 'changefreq' => 'yearly', 'priority' => '0.3'];
        }
        foreach (array_keys(config('catalog.country_pages')) as $key) {
            $urls[] = ['loc' => route('markets.show', $key), 'changefreq' => 'monthly', 'priority' => '0.85'];
        }
        foreach (config('catalog.hire') as $r) {
            $urls[] = ['loc' => route('hire.show', $r['slug']), 'changefreq' => 'monthly', 'priority' => '0.7'];
        }
        foreach (config('catalog.engagement') as $e) {
            $urls[] = ['loc' => route('engagement.show', $e['slug']), 'changefreq' => 'monthly', 'priority' => '0.75'];
        }
        foreach (config('catalog.industries') as $i) {
            $urls[] = ['loc' => route('industries.show', $i['slug']), 'changefreq' => 'monthly', 'priority' => '0.75'];
        }

        $xml = view('sitemap', [
            'urls' => $urls,
            'lastmod' => now()->toDateString(),
        ])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
