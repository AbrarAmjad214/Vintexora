<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CatalogController extends Controller
{
    private function crumbs(string ...$pairs): array
    {
        $out = [];
        foreach (array_chunk($pairs, 2) as [$label, $url]) {
            $out[] = ['label' => $label, 'url' => $url];
        }

        return $out;
    }

    private function find(string $key, string $slug): array
    {
        $item = collect(config("catalog.$key"))->firstWhere('slug', $slug);
        abort_unless($item, 404);

        return $item;
    }

    private function serviceLinks(array $slugs): array
    {
        $all = collect(config('vintexora.services'))->merge(config('catalog.more_services'));

        return $all->whereIn('slug', $slugs)->map(fn ($s) => [
            'title' => $s['title'],
            'text' => $s['short'],
            'url' => route('services.show', $s['slug']),
        ])->values()->all();
    }

    public function hireIndex(): View
    {
        $groups = collect(config('catalog.hire'))->groupBy('group');

        return view('pages.hub', [
            'title' => 'Hire Developers & Engineering Teams | Ventixora',
            'description' => 'Hire AI, React, Node.js, Laravel, .NET, mobile, QA, DevOps and design talent from Ventixora for teams in the UAE, USA, UK and Canada.',
            'crumbs' => $this->crumbs('Hire Talent', ''),
            'eyebrow' => 'Hire Talent',
            'h1' => 'Hire engineers and designers who plug into your team.',
            'sub' => 'Pick a role or stack. Choose staff augmentation, a dedicated team or a fixed-price project. We reply within 48 hours.',
            'groups' => $groups->map(fn ($items) => $items->map(fn ($r) => [
                'small' => $r['stack'],
                'title' => $r['title'],
                'text' => null,
                'url' => route('hire.show', $r['slug']),
            ])->all())->all(),
            'cta' => ['label' => 'Tell us who you need', 'url' => route('contact')],
        ]);
    }

    public function hireShow(string $slug): View
    {
        $role = $this->find('hire', $slug);
        $title = $role['title'];

        return view('pages.entity', [
            'title' => "Hire $title | Ventixora",
            'description' => "Hire $title ({$role['stack']}) for your team in the UAE, USA, UK or Canada. Staff augmentation, dedicated team or fixed-price delivery.",
            'crumbs' => $this->crumbs('Hire Talent', route('hire.index'), $title, ''),
            'eyebrow' => 'Hire · '.$role['group'],
            'h1' => "Hire $title.",
            'sub' => "Skills: {$role['stack']}. Engage them as an extension of your team or as part of a dedicated delivery unit.",
            'pointsHeading' => 'What you get',
            'points' => [
                ['title' => 'Role-matched profiles', 'text' => 'Share your stack, seniority and start date. We propose profiles that fit and you interview them.'],
                ['title' => 'Technical screening', 'text' => 'Review of past work and a practical technical conversation before you meet the candidate.'],
                ['title' => 'Your tools and process', 'text' => 'Engineers work inside your repositories, tickets and standups, or ours if we run delivery.'],
                ['title' => 'Overlap hours agreed up front', 'text' => 'Working windows set for UAE, UK, US or Canadian time zones before the contract starts.'],
                ['title' => 'Flexible engagement', 'text' => 'Start with a short engagement and scale as the roadmap needs.'],
                ['title' => 'Clear contracts', 'text' => 'NDA, IP assignment and notice terms agreed in writing.'],
            ],
            'stepsHeading' => 'How hiring works',
            'steps' => [
                ['title' => 'Brief', 'text' => 'Tell us the role, stack, seniority and timeline.'],
                ['title' => 'Shortlist', 'text' => 'We propose matching profiles.'],
                ['title' => 'Interview', 'text' => 'You meet and assess the candidates.'],
                ['title' => 'Onboard', 'text' => 'Contracts, access and first-sprint plan.'],
                ['title' => 'Review', 'text' => 'Regular check-ins and the freedom to adjust the team.'],
            ],
            'links' => collect(config('catalog.engagement'))->map(fn ($e) => [
                'title' => $e['title'], 'text' => $e['short'], 'url' => route('engagement.show', $e['slug']),
            ])->all(),
            'linksHeading' => 'Choose how to engage',
            'faqs' => [
                ['q' => 'How quickly can someone start?', 'a' => 'Timing depends on the role and availability. We confirm a realistic start date in our first written reply.'],
                ['q' => 'Can I interview before committing?', 'a' => 'Yes. You assess candidates before any contract is signed.'],
                ['q' => 'Can I scale the team later?', 'a' => 'Yes, with the notice period agreed in your contract.'],
            ],
        ]);
    }

    public function engagementShow(string $slug): View
    {
        $e = $this->find('engagement', $slug);

        return view('pages.entity', [
            'title' => "{$e['title']} | Ventixora",
            'description' => "{$e['short']} Available to businesses in the UAE, USA, UK and Canada.",
            'crumbs' => $this->crumbs('Pricing & Models', route('pricing'), $e['title'], ''),
            'eyebrow' => 'Engagement model',
            'h1' => $e['h1'],
            'sub' => $e['sub'],
            'pointsHeading' => 'How it works',
            'points' => $e['points'],
            'bestFor' => $e['best'],
            'links' => collect(config('catalog.hire'))->take(6)->map(fn ($r) => [
                'title' => $r['title'], 'text' => $r['stack'], 'url' => route('hire.show', $r['slug']),
            ])->all(),
            'linksHeading' => 'Popular roles',
            'faqs' => [
                ['q' => 'How is this priced?', 'a' => 'We quote after a short scoping call so the price reflects your roles, duration and time-zone needs. See the pricing page for how each model is billed.'],
                ['q' => 'Can we change model later?', 'a' => 'Yes. Many clients start with a fixed-price project and move to a dedicated team.'],
            ],
        ]);
    }

    public function industriesIndex(): View
    {
        return view('pages.hub', [
            'title' => 'Industries We Serve | Ventixora',
            'description' => 'Websites, software, POS, e-commerce and marketing for retail, hospitality, healthcare, fintech, education, real estate, logistics and professional services.',
            'crumbs' => $this->crumbs('Industries', ''),
            'eyebrow' => 'Industries',
            'h1' => 'Domain context before code.',
            'sub' => 'We learn how your sector buys, pays and complies before we scope the work.',
            'items' => collect(config('catalog.industries'))->map(fn ($i) => [
                'small' => 'Industry', 'title' => $i['title'], 'text' => $i['short'], 'url' => route('industries.show', $i['slug']),
            ])->all(),
            'cta' => ['label' => 'Discuss your industry', 'url' => route('contact')],
        ]);
    }

    public function industriesShow(string $slug): View
    {
        $i = $this->find('industries', $slug);

        return view('pages.entity', [
            'title' => "{$i['title']} Digital Solutions | Ventixora",
            'description' => "{$i['short']} Serving the UAE, USA, UK and Canada.",
            'crumbs' => $this->crumbs('Industries', route('industries.index'), $i['title'], ''),
            'eyebrow' => 'Industry',
            'h1' => $i['title'].': what we build and why.',
            'sub' => $i['short'],
            'pointsHeading' => 'Typical needs',
            'points' => array_map(fn ($n) => ['title' => $n, 'text' => null], $i['needs']),
            'links' => $this->serviceLinks($i['services']),
            'linksHeading' => 'Services most used in this sector',
            'faqs' => [
                ['q' => 'Do you have experience in this sector?', 'a' => 'Share what you are building and we will answer honestly, including relevant work we can show and where we would bring in a specialist.'],
                ['q' => 'Do rules differ by country?', 'a' => 'Yes. Tax, privacy and payment rules vary across the UAE, USA, UK and Canada. See our market pages for the local defaults we plan for.'],
            ],
        ]);
    }

    public function technologies(): View
    {
        return view('pages.technologies', [
            'groups' => config('catalog.technologies'),
        ]);
    }

    public function howWeWork(): View
    {
        return view('pages.how-we-work', ['steps' => config('catalog.method')]);
    }

    public function pricing(): View
    {
        return view('pages.pricing', [
            'models' => config('catalog.pricing_models'),
            'engagement' => config('catalog.engagement'),
        ]);
    }

    public function market(string $country): View
    {
        $m = config("catalog.country_pages.$country");
        abort_unless($m, 404);

        return view('pages.market-country', [
            'm' => $m,
            'key' => $country,
            'services' => array_merge(config('vintexora.services'), config('catalog.more_services')),
            'others' => collect(config('catalog.country_pages'))->except($country),
        ]);
    }

    public function terms(): View
    {
        return view('pages.legal', [
            'title' => 'Terms of Service | Ventixora',
            'h1' => 'Terms of Service',
            'sections' => [
                ['Scope', 'These terms describe how Ventixora provides digital services. Specific projects are governed by a written proposal or contract that takes precedence where it differs.'],
                ['Proposals and payment', 'Work starts after a written scope and agreed payment terms. Milestones, rates and invoice dates are set in the proposal.'],
                ['Intellectual property', 'On full payment, ownership of agreed deliverables transfers to the client, excluding third-party and open-source components, which keep their own licences.'],
                ['Client responsibilities', 'Clients supply timely content, access and feedback. Delays may move delivery dates.'],
                ['Confidentiality', 'Both parties keep the other’s non-public information confidential. A separate NDA can be signed on request.'],
                ['Warranties and liability', 'We deliver with reasonable skill and care. Except where law requires otherwise, liability is limited to fees paid for the affected work.'],
                ['Termination', 'Either party may end an engagement with the notice stated in the contract. Work completed to that date remains payable.'],
                ['Governing law', 'Governing law and venue are stated in each contract and may differ by client country.'],
                ['Contact', 'Questions about these terms: use the contact page.'],
            ],
        ]);
    }

    public function cookies(): View
    {
        return view('pages.legal', [
            'title' => 'Cookie Policy | Ventixora',
            'h1' => 'Cookie Policy',
            'sections' => [
                ['What cookies are', 'Small files stored on your device that help a website work and understand usage.'],
                ['What we use', 'Essential cookies for site operation, and analytics or marketing cookies only where enabled and, where the law requires it, with your consent.'],
                ['Managing cookies', 'You can block or delete cookies in your browser settings. Blocking essential cookies may affect parts of the site.'],
                ['Regional rules', 'We aim to respect cookie and privacy rules that apply to visitors from the UAE, United States, United Kingdom (UK GDPR/PECR) and Canada (PIPEDA/CASL).'],
                ['Contact', 'Questions about cookies: use the contact page.'],
            ],
        ]);
    }
}
