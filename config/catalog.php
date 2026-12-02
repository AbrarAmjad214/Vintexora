<?php

/*
 * Catalog for the expanded multinational site: extra service pillars, hire roles,
 * engagement models, industries, technologies and per-country market pages.
 * No invented statistics, clients, awards or testimonials belong here.
 */

$steps = fn (array $s) => array_map(fn ($t) => ['title' => $t[0], 'text' => $t[1]], $s);
$faq = fn (array $s) => array_map(fn ($t) => ['q' => $t[0], 'a' => $t[1]], $s);
$pts = fn (array $s) => array_map(fn ($t) => ['title' => $t[0], 'text' => $t[1]], $s);

$commonFaq = [
    ['How fast will I hear back?', 'Every enquiry gets a written reply within 48 hours with a scoped next step, not a generic brochure.'],
    ['Do you work across time zones?', 'Yes. We plan overlap windows for the UAE, UK, US and Canada up front and agree them in writing before work starts.'],
    ['Can we start small?', 'Yes. Most clients start with one scoped piece of work and add more only when the first one earns it.'],
];

return [

    // ---------------------------------------------------------------- extra service pillars
    'more_services' => [
        [
            'slug' => 'custom-software-development', 'nav' => 'Custom Software', 'title' => 'Custom Software Development', 'tag' => 'Build',
            'short' => 'Web platforms, internal tools, portals and APIs built to your workflow, not forced into a template.',
            'eyebrow' => 'Software Development',
            'h1' => 'Software built around how your business actually runs.',
            'sub' => 'Custom platforms, internal tools, customer portals and integrations for teams in the UAE, USA, UK and Canada.',
            'points' => $pts([
                ['Custom web platforms', 'Dashboards, portals, booking and marketplace products with role-based access and clean admin tools.'],
                ['Internal tools & ERP add-ons', 'Replace spreadsheets and WhatsApp approvals with one system your team can audit.'],
                ['API & integrations', 'Connect payments, CRM, accounting, POS and logistics so data stops being re-typed.'],
                ['Legacy modernisation', 'Move ageing PHP, .NET or desktop systems to a maintainable stack without a risky big-bang switch.'],
                ['Project rescue', 'Take over a stalled or over-budget build, audit the code and agree a recovery plan.'],
                ['Long-term support', 'Monitoring, patches and a monthly improvement backlog after launch.'],
            ]),
            'steps' => $steps([
                ['Discovery', 'Goals, users, constraints and what must exist on day one.'],
                ['Architecture', 'Stack, data model, integrations and hosting decisions written down.'],
                ['Sprints', 'Short cycles with a working demo each time.'],
                ['QA & hardening', 'Test plan, security review and performance check before release.'],
                ['Launch & support', 'Staged release, monitoring and a support window.'],
            ]),
            'faqs' => $faq([
                ['Fixed price or time-and-materials?', 'Both are possible. Well-defined scopes suit fixed price; evolving products suit a dedicated team. See our engagement models.'],
                ['Who owns the code?', 'You do. Code, repositories and credentials are handed over as agreed in the contract.'],
                ...$commonFaq,
            ]),
        ],
        [
            'slug' => 'ui-ux-design', 'nav' => 'UI/UX Design', 'title' => 'UI/UX Design', 'tag' => 'Design',
            'short' => 'Research-led product and website design, prototypes and design systems your developers can ship.',
            'eyebrow' => 'UI/UX Design',
            'h1' => 'Interfaces people understand in five seconds.',
            'sub' => 'Product design, UX audits, prototyping and design systems for web and mobile.',
            'points' => $pts([
                ['UX audit', 'Find where users drop off using analytics, recordings and heuristic review.'],
                ['Wireframes & prototypes', 'Clickable flows you can test with real users before a line of code is written.'],
                ['Visual design', 'Distinct brand-led interfaces, not recycled templates.'],
                ['Design systems', 'Reusable components, tokens and documentation so teams stay consistent.'],
                ['Accessibility', 'WCAG-aware contrast, focus states and structure from the start.'],
                ['RTL & localisation', 'Arabic and multi-language layouts planned into the design, not patched in later.'],
            ]),
            'steps' => $steps([
                ['Understand', 'Users, goals and current friction.'],
                ['Structure', 'Flows and information architecture.'],
                ['Design', 'Visual language and key screens.'],
                ['Prototype & test', 'Validate with real users.'],
                ['Handoff', 'Specs and components ready for development.'],
            ]),
            'faqs' => $faq([['Can you design and build?', 'Yes. Design hands straight into our web and mobile teams, or to your own developers.'], ...$commonFaq]),
        ],
        [
            'slug' => 'cyber-security', 'nav' => 'Cyber Security', 'title' => 'Cyber Security Services', 'tag' => 'Protect',
            'short' => 'Vulnerability assessments, penetration testing and hardening for websites, apps and cloud setups.',
            'eyebrow' => 'Cyber Security',
            'h1' => 'Find the weakness before someone else does.',
            'sub' => 'Security assessments, penetration testing and hardening for websites, apps, APIs and cloud infrastructure.',
            'points' => $pts([
                ['Vulnerability assessment', 'Scan and review web apps, servers and dependencies for known weaknesses.'],
                ['Penetration testing', 'Manual testing of web, API and mobile targets, with reproducible findings.'],
                ['Security hardening', 'Server, WordPress, Laravel and cloud configuration fixes.'],
                ['Access & identity review', 'Admin accounts, MFA, secrets and least-privilege checks.'],
                ['Compliance support', 'Controls and documentation groundwork for PCI-DSS, GDPR/UK GDPR, PIPEDA and UAE data rules. We support readiness; we do not certify.'],
                ['Incident clean-up', 'Malware removal, root-cause analysis and recovery for compromised sites.'],
            ]),
            'steps' => $steps([
                ['Scope', 'Agree targets, rules of engagement and written authorisation.'],
                ['Test', 'Automated and manual testing.'],
                ['Report', 'Findings ranked by risk with proof and fix guidance.'],
                ['Fix', 'We remediate or guide your team.'],
                ['Retest', 'Verify fixes and close findings.'],
            ]),
            'faqs' => $faq([['Do you test systems without permission?', 'Never. Every engagement starts with written authorisation and agreed scope.'], ...$commonFaq]),
        ],
        [
            'slug' => 'devops-cloud', 'nav' => 'DevOps & Cloud', 'title' => 'DevOps & Cloud Consulting', 'tag' => 'Scale',
            'short' => 'CI/CD, cloud migration, containers, monitoring and cost control on AWS, Azure and Google Cloud.',
            'eyebrow' => 'DevOps & Cloud',
            'h1' => 'Ship faster. Stay online. Pay for what you use.',
            'sub' => 'CI/CD pipelines, cloud migration, infrastructure as code and monitoring for growing products.',
            'points' => $pts([
                ['CI/CD pipelines', 'Automated build, test and deploy so releases are routine, not events.'],
                ['Cloud migration', 'Plan and move workloads to AWS, Azure or Google Cloud with rollback plans.'],
                ['Containers & orchestration', 'Docker and Kubernetes where they help, simple hosting where they do not.'],
                ['Infrastructure as code', 'Terraform-style repeatable environments.'],
                ['Monitoring & alerting', 'Uptime, logs and alerts that wake the right person.'],
                ['Cloud cost review', 'Find idle resources and right-size spend.'],
            ]),
            'steps' => $steps([
                ['Assess', 'Current setup, risks and costs.'],
                ['Design', 'Target architecture and migration plan.'],
                ['Build', 'Pipelines and infrastructure code.'],
                ['Migrate', 'Staged cut-over with rollback.'],
                ['Operate', 'Monitoring, backups and support.'],
            ]),
            'faqs' => $faq([['Which cloud do you recommend?', 'The one that fits your team, data location and budget. We are vendor-neutral.'], ...$commonFaq]),
        ],
        [
            'slug' => 'product-engineering-mvp', 'nav' => 'Product & MVP', 'title' => 'Product Engineering & MVP Development', 'tag' => 'Launch',
            'short' => 'Turn an idea into a testable MVP, then grow it into a maintainable product.',
            'eyebrow' => 'Product Engineering',
            'h1' => 'From idea to a product users can actually try.',
            'sub' => 'MVP scoping, rapid prototyping and product engineering for startups and new internal ventures.',
            'points' => $pts([
                ['MVP scoping', 'Cut the idea to the smallest version that proves demand.'],
                ['Rapid prototyping', 'Clickable prototype first, to test before building.'],
                ['Full-stack build', 'Web, mobile and backend by one accountable team.'],
                ['SaaS foundations', 'Authentication, billing, roles and multi-tenant structure done properly.'],
                ['Analytics from day one', 'Know what users do so the next sprint is evidence-based.'],
                ['Scale-up path', 'Refactor and harden once the product finds traction.'],
            ]),
            'steps' => $steps([
                ['Validate', 'Problem, users and success metric.'],
                ['Scope', 'MVP feature list and roadmap.'],
                ['Prototype', 'Test with real users.'],
                ['Build', 'Short sprints with demos.'],
                ['Launch & learn', 'Release, measure, iterate.'],
            ]),
            'faqs' => $faq([['How long does an MVP take?', 'It depends on scope. We give a written estimate after discovery rather than a number up front.'], ...$commonFaq]),
        ],
        [
            'slug' => 'data-analytics', 'nav' => 'Data & Analytics', 'title' => 'Data Engineering & Analytics', 'tag' => 'Insight',
            'short' => 'Data pipelines, dashboards and reporting so decisions stop depending on spreadsheets.',
            'eyebrow' => 'Data & Analytics',
            'h1' => 'One trusted number instead of five spreadsheets.',
            'sub' => 'Data pipelines, warehouses, dashboards and web scraping for reporting and decision-making.',
            'points' => $pts([
                ['Data pipelines', 'Collect and clean data from POS, e-commerce, ads and CRM.'],
                ['Dashboards & BI', 'Live dashboards in Looker Studio, Power BI or custom web apps.'],
                ['Data warehousing', 'BigQuery, Snowflake or Postgres structures that stay maintainable.'],
                ['Web data collection', 'Lawful, rate-limited data collection from public sources.'],
                ['Marketing analytics', 'GA4, tag management and attribution set up properly.'],
                ['ML-ready data', 'Prepare datasets for forecasting and AI features.'],
            ]),
            'steps' => $steps([
                ['Audit', 'What data exists and where.'],
                ['Model', 'Define metrics and structure.'],
                ['Pipe', 'Automate collection and cleaning.'],
                ['Visualise', 'Dashboards people use.'],
                ['Maintain', 'Monitoring and updates.'],
            ]),
            'faqs' => $faq([['Do you scrape any site?', 'No. We only collect data lawfully, respecting terms, robots rules and privacy law.'], ...$commonFaq]),
        ],
    ],

    // ---------------------------------------------------------------- hire talent
    'hire' => [
        ['slug' => 'ai-ml-engineers', 'title' => 'AI & Machine Learning Engineers', 'group' => 'AI & Data', 'stack' => 'Python, PyTorch, TensorFlow, scikit-learn'],
        ['slug' => 'llm-generative-ai-developers', 'title' => 'LLM & Generative AI Developers', 'group' => 'AI & Data', 'stack' => 'LLM APIs, RAG, vector databases, agents'],
        ['slug' => 'data-engineers', 'title' => 'Data Engineers', 'group' => 'AI & Data', 'stack' => 'SQL, Python, Airflow, BigQuery, Snowflake'],
        ['slug' => 'react-developers', 'title' => 'React & Next.js Developers', 'group' => 'Front-End', 'stack' => 'React, Next.js, TypeScript'],
        ['slug' => 'vue-angular-developers', 'title' => 'Vue & Angular Developers', 'group' => 'Front-End', 'stack' => 'Vue, Nuxt, Angular, TypeScript'],
        ['slug' => 'nodejs-developers', 'title' => 'Node.js Developers', 'group' => 'Back-End', 'stack' => 'Node.js, NestJS, Express, PostgreSQL'],
        ['slug' => 'python-django-developers', 'title' => 'Python & Django Developers', 'group' => 'Back-End', 'stack' => 'Python, Django, FastAPI'],
        ['slug' => 'laravel-php-developers', 'title' => 'Laravel & PHP Developers', 'group' => 'Back-End', 'stack' => 'Laravel, PHP, MySQL'],
        ['slug' => 'dotnet-java-developers', 'title' => '.NET & Java Developers', 'group' => 'Back-End', 'stack' => 'C#, .NET, Java, Spring Boot'],
        ['slug' => 'full-stack-developers', 'title' => 'Full-Stack Developers', 'group' => 'Full-Stack', 'stack' => 'MERN, MEAN, Laravel + Vue, Next.js'],
        ['slug' => 'mobile-app-developers', 'title' => 'Mobile App Developers', 'group' => 'Mobile', 'stack' => 'Flutter, React Native, Swift, Kotlin'],
        ['slug' => 'wordpress-shopify-developers', 'title' => 'WordPress & Shopify Developers', 'group' => 'CMS & Commerce', 'stack' => 'WordPress, WooCommerce, Shopify'],
        ['slug' => 'qa-test-engineers', 'title' => 'QA & Test Automation Engineers', 'group' => 'Quality', 'stack' => 'Cypress, Playwright, Selenium, Postman'],
        ['slug' => 'devops-engineers', 'title' => 'DevOps & Cloud Engineers', 'group' => 'Infrastructure', 'stack' => 'AWS, Azure, GCP, Docker, Kubernetes'],
        ['slug' => 'ui-ux-designers', 'title' => 'UI/UX Designers', 'group' => 'Design', 'stack' => 'Figma, design systems, prototyping'],
        ['slug' => 'saas-product-teams', 'title' => 'SaaS Product Teams', 'group' => 'Teams', 'stack' => 'PM, designer, developers and QA as one unit'],
    ],

    // ---------------------------------------------------------------- engagement models
    'engagement' => [
        [
            'slug' => 'staff-augmentation', 'title' => 'Staff Augmentation', 'short' => 'Add vetted engineers to your own team and manage them directly.',
            'h1' => 'Add engineers to your team without a long hiring cycle.',
            'sub' => 'You direct the work and the roadmap. We supply the people, contracts and onboarding support.',
            'points' => $pts([
                ['You stay in control', 'Engineers join your standups, tools and repos.'],
                ['Flexible size', 'Scale up or down as the roadmap changes, with agreed notice.'],
                ['Skills on demand', 'Front-end, back-end, mobile, QA, DevOps and data.'],
                ['Contracts handled', 'One agreement with us instead of many individual contracts.'],
            ]),
            'best' => ['Your team has a clear roadmap but lacks capacity', 'You need a niche skill for a few months', 'You already have product and engineering management'],
        ],
        [
            'slug' => 'dedicated-team', 'title' => 'Dedicated Development Team', 'short' => 'A team assigned to your product, with project management included.',
            'h1' => 'A dedicated team that works only on your product.',
            'sub' => 'We assemble developers, QA and a project manager around your goals and run delivery day to day.',
            'points' => $pts([
                ['Team built for you', 'Roles chosen for your stack and stage.'],
                ['Delivery management', 'A named project manager keeps sprints, reports and risks visible.'],
                ['Continuity', 'The same people stay on the product so knowledge is retained.'],
                ['Flexible models', 'Offshore, nearshore or hybrid with overlap hours for your time zone.'],
            ]),
            'best' => ['You are building a long-term product', 'You do not have in-house engineering management', 'You want one accountable team rather than individual contractors'],
        ],
        [
            'slug' => 'fixed-price-projects', 'title' => 'Fixed-Price Projects', 'short' => 'Defined scope, milestones and a price agreed before work starts.',
            'h1' => 'A defined scope, a defined price, defined milestones.',
            'sub' => 'Best when requirements are clear: we scope together, agree milestones and deliver against them.',
            'points' => $pts([
                ['Scope first', 'A written specification and acceptance criteria before the contract is signed.'],
                ['Milestone payments', 'Pay as agreed milestones are delivered and accepted.'],
                ['Change control', 'New ideas are estimated separately so the original scope stays protected.'],
                ['Clear handover', 'Code, documentation and credentials delivered at the end.'],
            ]),
            'best' => ['Requirements are well understood', 'You need a predictable budget', 'The project has a clear end point'],
        ],
    ],

    // ---------------------------------------------------------------- industries
    'industries' => [
        ['slug' => 'retail-ecommerce', 'title' => 'Retail & E-Commerce', 'short' => 'Stores, POS, inventory and marketing that connect online and in-store.', 'needs' => ['Shopify, WooCommerce and custom stores', 'POS and inventory sync', 'Local payments and delivery partners', 'Conversion and SEO programmes'], 'services' => ['ecommerce-solutions', 'pos-solutions', 'digital-marketing']],
        ['slug' => 'restaurants-hospitality', 'title' => 'Restaurants & Hospitality', 'short' => 'Ordering, POS, bookings and loyalty for F&B and hotels.', 'needs' => ['Online ordering and reservations', 'Kitchen-friendly POS', 'Loyalty and WhatsApp flows', 'Local SEO and reviews'], 'services' => ['pos-solutions', 'mobile-app-development', 'digital-marketing']],
        ['slug' => 'healthcare', 'title' => 'Healthcare & Clinics', 'short' => 'Patient-friendly sites, booking and secure workflows for clinics and pharmacies.', 'needs' => ['Appointment booking', 'Privacy-aware forms and data handling', 'Pharmacy POS', 'Local SEO and reputation'], 'services' => ['web-design-development', 'pos-solutions', 'cyber-security']],
        ['slug' => 'fintech', 'title' => 'Fintech & Payments', 'short' => 'Secure, compliant-minded products and integrations for money-moving apps.', 'needs' => ['Secure web and mobile apps', 'Payment and banking API integration', 'Security testing', 'Audit-friendly engineering'], 'services' => ['custom-software-development', 'cyber-security', 'software-quality-assurance']],
        ['slug' => 'education', 'title' => 'Education & E-Learning', 'short' => 'Learning platforms, portals and enrolment funnels for schools and academies.', 'needs' => ['LMS and course platforms', 'Parent and student portals', 'Enrolment marketing', 'Mobile learning apps'], 'services' => ['custom-software-development', 'mobile-app-development', 'digital-marketing']],
        ['slug' => 'real-estate', 'title' => 'Real Estate & Property', 'short' => 'Listing sites, CRM automation and lead generation for agencies and developers.', 'needs' => ['Listing and search platforms', 'CRM and lead routing', 'Virtual tour embeds', 'Paid and local SEO'], 'services' => ['web-design-development', 'ai-business-automation', 'digital-marketing']],
        ['slug' => 'logistics-on-demand', 'title' => 'Logistics & On-Demand', 'short' => 'Dispatch, tracking and booking apps for delivery and service businesses.', 'needs' => ['Driver and customer apps', 'Admin and dispatch dashboards', 'Payment and invoicing', 'Real-time tracking'], 'services' => ['mobile-app-development', 'custom-software-development', 'devops-cloud']],
        ['slug' => 'professional-services', 'title' => 'Professional & Corporate Services', 'short' => 'Credible websites, lead funnels and automation for firms that sell expertise.', 'needs' => ['Authority-building websites', 'Lead capture and CRM', 'Document and workflow automation', 'Brand identity'], 'services' => ['web-design-development', 'branding-visual-identity', 'ai-business-automation']],
    ],

    // ---------------------------------------------------------------- technologies
    'technologies' => [
        'Front-End' => ['React', 'Next.js', 'Vue.js', 'Nuxt', 'Angular', 'TypeScript', 'Tailwind CSS'],
        'Back-End' => ['Laravel', 'PHP', 'Node.js', 'NestJS', 'Python', 'Django', 'FastAPI', '.NET', 'Java'],
        'Mobile' => ['Flutter', 'React Native', 'Swift', 'Kotlin'],
        'CMS & Commerce' => ['WordPress', 'WooCommerce', 'Shopify', 'Magento'],
        'Data & AI' => ['PostgreSQL', 'MySQL', 'MongoDB', 'Redis', 'BigQuery', 'PyTorch', 'TensorFlow', 'LangChain'],
        'Cloud & DevOps' => ['AWS', 'Microsoft Azure', 'Google Cloud', 'Docker', 'Kubernetes', 'GitHub Actions', 'Terraform'],
        'Quality' => ['Cypress', 'Playwright', 'Selenium', 'Postman', 'JMeter'],
        'Design' => ['Figma', 'Adobe XD', 'Design systems'],
    ],

    // ---------------------------------------------------------------- how we work
    'method' => $steps([
        ['Diagnose', 'We start with your goal, users, constraints and what is already working or broken. You get a written summary of what we understood.'],
        ['Scope', 'Deliverables, milestones, owners and risks written down. You see what is in, what is out and what it costs before anything starts.'],
        ['Design & plan', 'Architecture, flows and a delivery plan with dates, sign-off points and overlap hours for your time zone.'],
        ['Build in sprints', 'Short cycles with working demos. You see progress in a staging link, not a status email.'],
        ['Prove', 'Testing, security and performance checks against the agreed acceptance criteria.'],
        ['Launch & improve', 'Staged release, monitoring and a support window, then a prioritised improvement backlog.'],
    ]),

    // ---------------------------------------------------------------- per-country markets
    'country_pages' => [
        'uae' => [
            'code' => 'AE', 'name' => 'United Arab Emirates', 'short' => 'UAE', 'currency' => 'AED', 'hreflang' => 'en-AE',
            'h1' => 'Digital growth for businesses in the UAE.',
            'sub' => 'Websites, stores, POS, marketing, apps and automation built for Gulf customers, VAT and WhatsApp-first buying.',
            'cities' => ['Dubai', 'Abu Dhabi', 'Sharjah', 'Ajman', 'Ras Al Khaimah', 'Fujairah'],
            'local' => $pts([
                ['Tax & invoicing', 'UAE VAT (5%) on invoices and receipts, TRN display, and awareness of the FTA e-invoicing direction for POS and billing.'],
                ['Payments', 'Cards plus Gulf gateways, Apple Pay, cash on delivery and buy-now-pay-later options such as Tabby and Tamara.'],
                ['Language & culture', 'Arabic and English, right-to-left layouts, Ramadan and National Day campaign calendars.'],
                ['Search & social', 'Google, Instagram, TikTok and WhatsApp are core; local Google Business Profile matters for walk-in trade.'],
                ['Data & privacy', 'UAE PDPL awareness for forms, cookies and customer data.'],
            ]),
            'faq' => $faq([['Do you support Arabic websites?', 'Yes, with proper RTL layouts and Arabic typography, tested on real devices.'], ['Is your POS VAT-ready?', 'Our POS work is built around UAE VAT invoicing and reporting. We confirm requirements with your accountant for each deployment.']]),
        ],
        'usa' => [
            'code' => 'US', 'name' => 'United States', 'short' => 'USA', 'currency' => 'USD', 'hreflang' => 'en-US',
            'h1' => 'Web, product and growth teams for US businesses.',
            'sub' => 'Engineering and marketing capacity for American brands, with overlap hours for US time zones.',
            'cities' => ['New York', 'California', 'Texas', 'Florida', 'Remote-first across all states'],
            'local' => $pts([
                ['Tax & commerce', 'State-by-state sales tax handling through providers such as Stripe Tax, Avalara or TaxJar.'],
                ['Payments', 'Cards, Apple Pay and Google Pay, PayPal, Shop Pay and buy-now-pay-later such as Affirm or Klarna.'],
                ['Accessibility', 'WCAG 2.1 AA aware builds to reduce ADA-related website risk. We build for accessibility; we are not a legal service.'],
                ['Privacy', 'CCPA/CPRA aware consent, data-request flows and cookie handling.'],
                ['Time zones', 'Agreed overlap windows with Eastern and Pacific teams, and written async updates.'],
            ]),
            'faq' => $faq([['Can your team work US hours?', 'We agree overlap windows with your team up front, typically a fixed daily block, and keep everything documented for async work.'], ['Do you sign NDAs and IP assignment?', 'Yes. Code and deliverables are assigned to you as agreed in the contract.']]),
        ],
        'uk' => [
            'code' => 'GB', 'name' => 'United Kingdom', 'short' => 'UK', 'currency' => 'GBP', 'hreflang' => 'en-GB',
            'h1' => 'Digital delivery for UK businesses.',
            'sub' => 'Websites, e-commerce, software and marketing aligned with UK VAT, GDPR and customer expectations.',
            'cities' => ['London', 'Manchester', 'Birmingham', 'Edinburgh', 'Remote UK-wide'],
            'local' => $pts([
                ['Tax & invoicing', 'UK VAT (20% standard rate) on invoices and storefronts, and Making Tax Digital awareness for accounting integrations.'],
                ['Privacy', 'UK GDPR and PECR aware cookie consent, data processing and marketing consent.'],
                ['Payments', 'Cards, Apple Pay, PayPal, Klarna, Clearpay and direct debit via providers such as GoCardless.'],
                ['Search behaviour', 'UK English copy, local search intent and Google Business Profile for regional trade.'],
                ['Time zones', 'Strong morning overlap with UAE and Pakistan-based delivery teams.'],
            ]),
            'faq' => $faq([['Are your builds UK GDPR aware?', 'Yes. Consent banners, data forms and processor agreements are planned into the build.'], ['Do you invoice in GBP?', 'We can quote and invoice in GBP. Confirm currency during scoping.']]),
        ],
        'canada' => [
            'code' => 'CA', 'name' => 'Canada', 'short' => 'Canada', 'currency' => 'CAD', 'hreflang' => 'en-CA',
            'h1' => 'Web, software and growth support for Canadian businesses.',
            'sub' => 'English and French-ready digital work with Canadian tax, privacy and payment practice.',
            'cities' => ['Toronto', 'Vancouver', 'Calgary', 'Montreal', 'Remote Canada-wide'],
            'local' => $pts([
                ['Tax & commerce', 'GST/HST/PST/QST handling that varies by province, configured through your commerce platform or tax provider.'],
                ['Payments', 'Cards, Interac e-Transfer, Apple Pay, PayPal and processors such as Stripe or Moneris.'],
                ['Language', 'English and French content; Quebec projects planned with French-language requirements in mind.'],
                ['Privacy & email', 'PIPEDA aware data handling and CASL-aware email consent.'],
                ['Accessibility', 'AODA and WCAG-aware builds, particularly relevant in Ontario.'],
            ]),
            'faq' => $faq([['Can you build bilingual English/French sites?', 'Yes, with proper content structure and translation workflow for both languages.'], ['Do you work across Canadian time zones?', 'Yes. We agree overlap windows for Eastern through Pacific teams.']]),
        ],
    ],

    // ---------------------------------------------------------------- pricing models
    'pricing_models' => [
        ['title' => 'Project (fixed price)', 'for' => 'Clear scope, one-off build', 'text' => 'Agreed scope, milestones and price. Best for websites, stores, MVPs and defined integrations.'],
        ['title' => 'Dedicated team (monthly)', 'for' => 'Long-term product work', 'text' => 'A team of developers, QA and a project manager on a monthly fee. Scale up or down with notice.'],
        ['title' => 'Staff augmentation (hourly or monthly)', 'for' => 'Extra capacity for your team', 'text' => 'Individual engineers joining your team, billed by month or hours worked.'],
        ['title' => 'Retainer (growth & support)', 'for' => 'Marketing, maintenance and improvement', 'text' => 'A monthly scope for SEO, ads, maintenance, hosting or iterative improvements.'],
    ],
];
