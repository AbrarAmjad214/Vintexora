<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'services' => config('vintexora.services'),
        ]);
    }

    public function show(string $slug): View|Response
    {
        $service = collect(config('vintexora.services'))->firstWhere('slug', $slug);

        if (! $service) {
            $extra = collect(config('catalog.more_services'))->firstWhere('slug', $slug);
            abort_unless($extra, 404);

            return view('pages.entity', [
                'title' => $extra['title'].' | UAE, USA, UK & Canada | Ventixora',
                'description' => $extra['short'].' For businesses in the UAE, USA, UK and Canada.',
                'crumbs' => [['label' => 'Services', 'url' => route('services.index')], ['label' => $extra['nav'], 'url' => '']],
                'eyebrow' => $extra['eyebrow'],
                'h1' => $extra['h1'],
                'sub' => $extra['sub'],
                'pointsHeading' => 'What we deliver',
                'points' => $extra['points'],
                'stepsHeading' => 'How we deliver',
                'steps' => $extra['steps'],
                'links' => collect(config('catalog.engagement'))->map(fn ($e) => [
                    'title' => $e['title'], 'text' => $e['short'], 'url' => route('engagement.show', $e['slug']),
                ])->all(),
                'linksHeading' => 'Ways to work with us',
                'faqs' => $extra['faqs'],
                'schemaService' => $extra['title'],
            ]);
        }

        $view = 'services.'.$slug;

        if (! view()->exists($view)) {
            abort(404);
        }

        return view($view, [
            'service' => $service,
            'services' => config('vintexora.services'),
        ]);
    }
}
