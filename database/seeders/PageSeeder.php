<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // Retire the discontinued Server Hosting page (a 301 redirect is seeded separately).
        $legacy = Page::where('slug', 'server-hosting')->first();
        if ($legacy) {
            $legacy->sections()->delete();
            $legacy->seo()->delete();
            $legacy->delete();
        }

        foreach ($this->pages() as $data) {
            $sections = $data['sections'] ?? [];
            $seo = $data['seo'] ?? [];
            unset($data['sections'], $data['seo']);

            $page = Page::updateOrCreate(['slug' => $data['slug']], array_merge([
                'template' => 'default',
                'status' => 'published',
                'is_system' => true,
                'is_in_sitemap' => true,
                'published_at' => now(),
            ], $data));

            // Idempotent: rebuild sections from scratch each run.
            $page->sections()->delete();
            foreach (array_values($sections) as $i => $section) {
                $page->sections()->create([
                    'type' => $section['type'],
                    'data' => $section['data'] ?? [],
                    'sort_order' => $i,
                    'is_visible' => true,
                ]);
            }

            $page->seo()->updateOrCreate([], array_merge([
                'robots' => 'index, follow',
            ], $seo));
        }
    }

    private function pages(): array
    {
        return [
            // ---------------------------------------------------------------- HOME
            [
                'title' => 'Home',
                'slug' => 'home',
                'excerpt' => 'Professional, affordable websites for growing businesses — fixed pricing, fast delivery, full ownership.',
                'seo' => [
                    'title' => 'Professional Websites at Affordable Prices',
                    'description' => 'Get a professionally designed, mobile-ready website from $199. Fixed one-time pricing, fast delivery, SEO-ready, full ownership. Serving businesses worldwide — in every country.',
                    'focus_keyword' => 'affordable website design',
                ],
                'sections' => [
                    ['type' => 'hero', 'data' => [
                        'eyebrow' => 'Affordable · Professional · Global',
                        'heading' => 'Professional Websites at',
                        'highlight' => 'Affordable Prices',
                        'subheading' => 'Launch your business online with a professionally designed, mobile-ready website — transparent fixed pricing, fast delivery, and reliable support. We work with businesses worldwide, in every country.',
                        'primary_label' => 'Get Your Website', 'primary_url' => '/contact',
                        'secondary_label' => 'Explore Our Packages', 'secondary_url' => '/pricing',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'Why Choose Us',
                        'heading' => 'Everything you need to succeed online',
                        'items' => [
                            ['icon' => 'gauge', 'title' => 'Fast, Reliable Delivery', 'text' => 'Most websites go live in 1–3 weeks, hand-built with clean, fast, mobile-first code.'],
                            ['icon' => 'target', 'title' => 'Transparent Fixed Pricing', 'text' => 'Clear one-time prices with no monthly lock-in and no surprise fees — you know exactly what you pay.'],
                            ['icon' => 'search', 'title' => 'SEO-Ready From Day One', 'text' => 'Every site ships with clean markup, titles, meta tags and fast load times so Google can find you.'],
                            ['icon' => 'shield', 'title' => 'You Own Everything', 'text' => 'Your website, code and content stay yours. Host it anywhere, with friendly support after launch.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Questions',
                        'heading' => 'Frequently asked questions',
                        'items' => [
                            ['question' => 'How much does a professional website cost?', 'answer' => 'Our fixed packages start at $199 for a 5-page Starter site and go up to $599 for a 20-page Premium site. Custom and e-commerce projects are quoted to fit. Agencies in the USA and UK typically charge several thousand dollars for comparable work.'],
                            ['question' => 'How long will my website take?', 'answer' => 'Starter sites are usually delivered in about 7 days, Business sites in around 12 days, and Premium sites in roughly 3 weeks — depending on how quickly you share content and feedback.'],
                            ['question' => 'Do I own my website once it is built?', 'answer' => 'Yes. You own your website, its code and all content outright. There is no monthly lock-in — you can host it anywhere, and we will help you set it up.'],
                            ['question' => 'Which countries do you work with?', 'answer' => 'Every country. We are a remote-first studio and work with businesses anywhere in the world — every project is handled online, so your location is never a barrier.'],
                            ['question' => 'Is my website good for SEO?', 'answer' => 'Yes. Every website we build includes on-page SEO fundamentals — clean titles and meta descriptions, logical headings, fast performance, an XML sitemap and structured data — so search engines can crawl and understand your pages from day one.'],
                            ['question' => 'Will my website work on mobile phones?', 'answer' => 'Always. Every site is mobile-first and tested across phones, tablets and desktops, with fast load times and accessible, readable layouts.'],
                            ['question' => 'Do you provide hosting and a domain?', 'answer' => 'We focus on design and development rather than reselling hosting, so your website stays in your own name and you can host it wherever you prefer. We will guide you through choosing a reliable host and connecting your domain at no extra charge.'],
                            ['question' => 'Can you redesign my existing website?', 'answer' => 'Yes. We can rebuild an outdated, slow or hard-to-edit site into a modern, fast one while preserving your existing URLs and search rankings wherever possible.'],
                            ['question' => 'What makes you different from a DIY website builder?', 'answer' => 'A builder leaves you to design, write and maintain everything yourself, often on a slow, templated site you rent monthly. We hand-build a fast, SEO-ready site around your business, give you full ownership, and stay on hand to help — so you can run your business instead of wrestling with a page editor.'],
                            ['question' => 'How do I get started?', 'answer' => 'Share your requirements through our short project form and we will reply quickly with a free quote and a 15-minute review call to confirm scope, timeline and a fixed price before any work begins.'],
                        ],
                    ]],
                    ['type' => 'cta', 'data' => [
                        'eyebrow' => 'Ready to Launch?',
                        'heading' => 'Get your professional website today',
                        'text' => 'Submit your requirements and get a free quote plus a 15-minute review meeting — no obligation.',
                        'button_label' => 'Get Your Website', 'button_url' => '/contact',
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- ABOUT
            [
                'title' => 'About Us',
                'slug' => 'about',
                'excerpt' => 'We build professional, affordable websites for small businesses worldwide — with transparent pricing and no jargon.',
                'seo' => [
                    'title' => 'About Us — Affordable Website Design Agency',
                    'description' => 'Learn who we are: a remote-first web design studio helping small businesses around the world launch professional websites at honest, fixed prices — in any country.',
                    'focus_keyword' => 'affordable web design agency',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'About Us',
                        'heading' => 'Affordable websites, built the honest way',
                        'width' => 'normal',
                        'body' => '<p>We started with a simple belief: every small business deserves a professional website without the mystery pricing, the endless upsells, or the monthly lock-in. For years, getting a decent website meant either wrestling with a clunky DIY builder or paying an agency several thousand dollars for work you never really understood — or owned.</p>'
                            .'<p>We do things differently. We design and build fast, mobile-ready, search-friendly websites at <a href="/pricing">clear fixed prices</a>, hand them over in full, and stick around to help afterwards. No retainers you can\'t escape. No surprise invoices. No code you\'re not allowed to touch.</p>'
                            .'<h3>A real team behind your project</h3>'
                            .'<p>We\'re a growing studio of 50+ developers, designers and specialists working remotely across time zones. That means we can match the right people to your project, keep delivery fast, and give you a real point of contact — not an anonymous queue. Our team keeps growing as demand for our work grows.</p>'
                            .'<h3>Who we work with</h3>'
                            .'<p>We partner with founders, freelancers, local service businesses, consultants and small teams all over the world — from North America and Europe to Asia, the Middle East, Africa and Oceania. Whether you need a simple 5-page brochure site or a 20-page business website with a blog, we match the work to your goals and your budget — and tell you honestly when you need less than you think.</p>'
                            .'<h3>Affordable is not the same as cheap</h3>'
                            .'<p>Affordable means fair, transparent pricing and no waste. It does not mean cutting corners. Every site we build is responsive, accessible, optimised for Core Web Vitals, and set up with the on-page SEO basics that help you get found on Google. See exactly <a href="/how-it-works">how we work</a>, or <a href="/services">browse our services</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Value',
                        'heading' => 'The principles behind every project',
                        'items' => [
                            ['icon' => 'target', 'title' => 'Transparency', 'text' => 'Fixed prices agreed in writing before we start. What we quote is what you pay — always.'],
                            ['icon' => 'star', 'title' => 'Craftsmanship', 'text' => 'Clean, hand-checked code and considered design. Fast, accessible and built to last.'],
                            ['icon' => 'gauge', 'title' => 'Speed, No Shortcuts', 'text' => 'We move quickly and keep you updated — without skipping the details that matter.'],
                            ['icon' => 'share', 'title' => 'Real Partnership', 'text' => 'You talk to the people building your site, before and after launch. No call-centre scripts.'],
                        ],
                    ]],
                    ['type' => 'stats', 'data' => [
                        'eyebrow' => 'At a Glance',
                        'heading' => 'What working with us looks like',
                        'items' => [
                            ['value' => '50', 'suffix' => '+', 'label' => 'In-house developers'],
                            ['value' => '7', 'suffix' => '-day', 'label' => 'Fastest delivery'],
                            ['value' => '$199', 'suffix' => '', 'label' => 'Starting price'],
                            ['value' => '100', 'suffix' => '%', 'label' => 'Ownership you keep'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'About FAQ',
                        'heading' => 'Common questions about working with us',
                        'items' => [
                            ['question' => 'Who are you and what do you do?', 'answer' => 'We are a remote-first web design studio that builds professional, affordable websites for small businesses around the world. We handle design, development, e-commerce, redesigns and on-page SEO at clear fixed prices.'],
                            ['question' => 'How big is your team?', 'answer' => 'We are a growing studio of 50+ developers, designers and specialists working remotely across time zones, so we can match the right people to your project and keep delivery fast.'],
                            ['question' => 'Where are you based and which countries do you serve?', 'answer' => 'We work remotely with businesses in every country. Everything is handled online, prices are shown in USD, and your location is never a barrier to working with us.'],
                            ['question' => 'What makes you different from other agencies?', 'answer' => 'Transparent fixed pricing agreed in writing before we start, full ownership handed to you, no monthly lock-in, and a real person to talk to. What we quote is what you pay.'],
                            ['question' => 'Does affordable mean low quality?', 'answer' => 'No. Affordable means fair, transparent pricing with no waste — not cut corners. Every site is responsive, accessible, optimised for Core Web Vitals and set up with on-page SEO basics.'],
                            ['question' => 'Do you work with small businesses and startups?', 'answer' => 'Yes — that is who we are built for. We partner with founders, freelancers, local service businesses, consultants and small teams, and match the work to your goals and budget.'],
                            ['question' => 'Will I talk to a real person?', 'answer' => 'Yes. You deal directly with the people working on your site, before and after launch — no call-centre scripts and no anonymous ticket queue.'],
                            ['question' => 'Do I own the website you build?', 'answer' => 'Completely. You own the website, its code and all content, and you can host it anywhere you like. There is no lock-in and no monthly fee to keep it online.'],
                            ['question' => 'Do you offer more than just websites?', 'answer' => 'Yes. Alongside web design and development we build business automation, AI agents and chatbots, CRM solutions, WhatsApp and omnichannel messaging, custom web apps and API integrations — so we can grow with your business as your needs expand.'],
                            ['question' => 'How do I start a project with you?', 'answer' => 'Share your requirements through our short project form. We reply quickly with a free quote and a 15-minute review call to confirm scope, timeline and a fixed price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- SERVICES
            [
                'title' => 'Services',
                'slug' => 'services',
                'excerpt' => 'Web design, development, e-commerce, SEO, business automation, AI agents, CRM, WhatsApp and custom web apps — everything to launch and grow online.',
                'seo' => [
                    'title' => 'Web Design, Development, Automation, AI & SEO Services',
                    'description' => 'Professional website design, development, e-commerce, SEO, business automation, AI agents and chatbots, CRM, WhatsApp omnichannel and custom web apps — for businesses worldwide at affordable prices.',
                    'focus_keyword' => 'web design and development services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Our Services',
                        'heading' => 'Websites and web services that grow your business',
                        'width' => 'normal',
                        'body' => '<p>From your first business website to a full e-commerce store, we offer the services small businesses actually need — nothing padded, nothing you won\'t use. And as your business grows, we grow with you: beyond web design and development we build <a href="/business-automation">business automation</a>, <a href="/ai-agents-chatbots">AI agents and chatbots</a>, <a href="/crm-development">CRM systems</a>, <a href="/whatsapp-omnichannel">WhatsApp and omnichannel messaging</a>, <a href="/custom-web-applications">custom web applications</a> and <a href="/api-integration">API integrations</a>. Every engagement is quoted at a clear fixed price, and everything we build is fast, responsive and SEO-ready. Explore each service below, see the <a href="/industries">industries we work with</a>, <a href="/pricing">compare our packages</a>, or <a href="/contact">tell us your goals</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Do',
                        'heading' => 'Services built around your goals',
                        'items' => [
                            ['icon' => 'brush', 'title' => 'Website Design', 'text' => 'Modern, on-brand, mobile-first design that builds trust and turns visitors into enquiries.', 'href' => '/website-design'],
                            ['icon' => 'code', 'title' => 'Website Development', 'text' => 'Fast, clean, standards-based builds with contact and inquiry forms wired up and working.', 'href' => '/website-design'],
                            ['icon' => 'trending', 'title' => 'E-Commerce Websites', 'text' => 'Sell online with a clear product catalogue, secure checkout and a dashboard you can manage.', 'href' => '/ecommerce-website-development'],
                            ['icon' => 'layout', 'title' => 'Website Redesign', 'text' => 'Refresh an outdated or slow site into a modern, high-converting presence — without losing your SEO.', 'href' => '/website-redesign'],
                            ['icon' => 'search', 'title' => 'On-Page & Technical SEO', 'text' => 'Titles, meta tags, clean URLs, schema and fast load times so Google can find and rank you.', 'href' => '/seo-services'],
                            ['icon' => 'shield', 'title' => 'Care & Support', 'text' => 'Updates, fixes, backups and friendly help after launch, so your site stays fast and secure.', 'href' => '/website-maintenance'],
                            ['icon' => 'bolt', 'title' => 'Business Automation', 'text' => 'Automate repetitive tasks, forms, follow-ups and workflows so your team spends time on real work.', 'href' => '/business-automation'],
                            ['icon' => 'share', 'title' => 'AI Agents & Chatbots', 'text' => 'Smart assistants that answer customers instantly, qualify leads and book enquiries around the clock.', 'href' => '/ai-agents-chatbots'],
                            ['icon' => 'users', 'title' => 'CRM Development', 'text' => 'Track leads, deals and customers in one place with a CRM shaped around how your business actually works.', 'href' => '/crm-development'],
                            ['icon' => 'whatsapp', 'title' => 'WhatsApp & Omnichannel', 'text' => 'Reach customers on WhatsApp, email and chat from one shared inbox with automated replies.', 'href' => '/whatsapp-omnichannel'],
                            ['icon' => 'layout', 'title' => 'Custom Web Applications', 'text' => 'Dashboards, portals and internal tools built to fit your exact process — not off-the-shelf software.', 'href' => '/custom-web-applications'],
                            ['icon' => 'code', 'title' => 'API Integration', 'text' => 'Connect your website and tools to payment, messaging, CRM and third-party systems that talk to each other.', 'href' => '/api-integration'],
                        ],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'Simple, fixed-price website packages',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Services FAQ',
                        'heading' => 'Common questions about our services',
                        'items' => [
                            ['question' => 'Which service or package is right for me?', 'answer' => 'If you need a straightforward professional presence, the Starter or Business package covers most small businesses. Choose Premium for a larger content-rich site with a blog, or request a Custom quote for e-commerce and advanced features. Tell us your goals and we\'ll recommend honestly.'],
                            ['question' => 'Can you redesign my existing website?', 'answer' => 'Yes. We can rebuild an outdated, slow or hard-to-edit site into a modern, fast one while preserving your existing URLs and search rankings wherever possible.'],
                            ['question' => 'Do you build online stores?', 'answer' => 'Yes — e-commerce sites are handled as Custom projects so we can scope your products, payments and shipping properly. Request a quote and we\'ll prepare a tailored plan.'],
                            ['question' => 'Is SEO included?', 'answer' => 'On-page SEO basics (titles, meta descriptions, clean URLs, fast performance and structured data) are included with every build. Ongoing SEO campaigns and content can be added on request.'],
                            ['question' => 'Do you work with businesses outside my own country?', 'answer' => 'Yes. We are a remote-first studio and work with businesses in every country. All communication happens online, prices are shown in USD, and your location is never a barrier to working with us.'],
                            ['question' => 'What is the difference between design and development?', 'answer' => 'Design is how your site looks and guides visitors; development is building that design into fast, working code with forms and features wired up. Every project we deliver includes both, so you get a finished, functioning website — not just a mock-up.'],
                            ['question' => 'Can I add features like a blog or booking later?', 'answer' => 'Yes. We build your site so it can grow. You can add pages, a blog, booking or other features later — the Premium package already includes a blog, and anything extra can be quoted when you need it.'],
                            ['question' => 'Do you write the content for my website?', 'answer' => 'You know your business best, so you provide the core information, and we help structure and polish it. If you would like us to write or refine your copy, that can be arranged as an add-on.'],
                            ['question' => 'What happens after my website launches?', 'answer' => 'You receive full ownership of the website, its code and content. Business and Premium packages include free technical support (3 and 6 months), and ongoing care can be arranged affordably afterwards.'],
                            ['question' => 'How do I get a quote for my project?', 'answer' => 'Share your requirements through our short project form. We reply quickly with a free quote and a 15-minute review call to confirm scope, timeline and a fixed price before any work begins.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- INDUSTRIES
            [
                'title' => 'Industries We Serve',
                'slug' => 'industries',
                'excerpt' => 'Websites tailored to your industry — from restaurants and clinics to trades, startups and online stores, anywhere in the world.',
                'seo' => [
                    'title' => 'Industries We Serve — Website Design for Every Business',
                    'description' => 'Affordable, professional websites tailored to your industry: restaurants, clinics, trades, consultants, startups, online stores, real estate and nonprofits — for businesses worldwide.',
                    'focus_keyword' => 'website design for small business industries',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Industries',
                        'heading' => 'Websites built around your industry',
                        'width' => 'normal',
                        'body' => '<p>Every industry sells trust differently. A restaurant needs a mouth-watering menu and easy bookings; a clinic needs reassurance and clear appointment paths; a trade business needs fast quotes and local credibility. We design each website around how <em>your</em> customers actually decide — while keeping the same honest, fixed pricing for everyone. Explore a few of the industries we work with below, then <a href="/contact">tell us about yours</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'Who We Help',
                        'heading' => 'Tailored websites for every kind of business',
                        'items' => [
                            ['icon' => 'star', 'title' => 'Restaurants & Cafés', 'text' => 'Appetising menus, photo galleries, opening hours and one-tap bookings or orders.'],
                            ['icon' => 'shield', 'title' => 'Clinics & Wellness', 'text' => 'Trust-building, accessible sites with clear services and easy appointment requests.'],
                            ['icon' => 'bolt', 'title' => 'Trades & Home Services', 'text' => 'Fast-loading sites with quote forms, service areas and credibility that wins local jobs.'],
                            ['icon' => 'target', 'title' => 'Consultants & Coaches', 'text' => 'Authority-driven personal brands with lead capture, testimonials and clear offers.'],
                            ['icon' => 'rocket', 'title' => 'Startups & SaaS', 'text' => 'Modern, conversion-focused landing pages and marketing sites that scale with you.'],
                            ['icon' => 'trending', 'title' => 'Shops & E-Commerce', 'text' => 'Clean product catalogues, secure checkout and a dashboard you can manage yourself.'],
                            ['icon' => 'map', 'title' => 'Real Estate & Agencies', 'text' => 'Listing-friendly layouts, enquiry forms and polished portfolios that build confidence.'],
                            ['icon' => 'share', 'title' => 'Nonprofits & Community', 'text' => 'Mission-first sites with donation and sign-up journeys that move people to act.'],
                        ],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'One honest price, whatever your industry',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Industries FAQ',
                        'heading' => 'Common questions about industry websites',
                        'items' => [
                            ['question' => 'Do you only work with the industries listed here?', 'answer' => 'Not at all. Those are just common examples. We build websites for almost any kind of business — if you do not see yours, tell us about it and we will tailor the site to how your customers decide.'],
                            ['question' => 'I am in a niche or unusual industry — can you still help?', 'answer' => 'Yes. We start by understanding how your particular customers choose and what action you need from them, then design the site around that. The industry does not need to be on a list for us to build it well.'],
                            ['question' => 'Do you build restaurant and cafe websites?', 'answer' => 'Yes. We create appetising menu pages, photo galleries, opening hours and one-tap booking or ordering, all optimised for the phones most diners use to find you.'],
                            ['question' => 'Can you build a website for my clinic or practice?', 'answer' => 'Yes. We build trust-focused, accessible sites for clinics and wellness businesses, with clear services and easy appointment requests that reassure patients.'],
                            ['question' => 'Do you work with tradespeople and home services?', 'answer' => 'Yes. We build fast-loading sites with quote request forms, clear service areas and the local credibility that helps trades win more jobs.'],
                            ['question' => 'Can you build for consultants and coaches?', 'answer' => 'Yes. We create authority-driven personal brands with lead capture, clear offers and space for testimonials, so visitors trust you and get in touch.'],
                            ['question' => 'Do you build sites for startups and SaaS?', 'answer' => 'Yes. We build modern, conversion-focused marketing sites and landing pages that explain your product clearly and scale as you grow.'],
                            ['question' => 'Can you build an online store for my shop?', 'answer' => 'Yes. We build e-commerce sites with a clean product catalogue, secure checkout and a dashboard you can manage yourself. See our e-commerce development service for details.'],
                            ['question' => 'Do you work with nonprofits and community groups?', 'answer' => 'Yes. We build mission-first sites with clear donation and sign-up journeys that move people to act and support your cause.'],
                            ['question' => 'Does the price change depending on my industry?', 'answer' => 'No. We keep the same honest, fixed pricing for everyone. Your industry shapes the design and content, not the cost of your package.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- HOW IT WORKS
            [
                'title' => 'How It Works',
                'slug' => 'how-it-works',
                'excerpt' => 'A clear four-step process — from your first enquiry to launch and beyond, with a free 15-minute review call.',
                'seo' => [
                    'title' => 'How It Works — Our Website Design Process',
                    'description' => 'See our simple four-step website process: submit requirements, a free 15-minute review call, design and build, then launch and support. Clear timelines and fixed pricing throughout.',
                    'focus_keyword' => 'website design process',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'A simple, transparent process from start to launch',
                        'width' => 'normal',
                        'body' => '<p>Getting a website shouldn\'t feel like a leap of faith. Our process is deliberately simple and low-pressure: you tell us what you need, we confirm scope and a fixed price on a short call, and only then do we start building. Here\'s exactly what to expect.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'The Process',
                        'heading' => 'From inquiry to launch in four steps',
                        'items' => [
                            ['icon' => 'cursor', 'title' => '1. Submit Requirements', 'text' => 'Pick a package and tell us about your business and goals using our short project form. It takes about two minutes.'],
                            ['icon' => 'phone', 'title' => '2. Free 15-Minute Review', 'text' => 'We review your request and schedule a quick call to confirm scope, answer questions and agree a clear timeline and fixed price.'],
                            ['icon' => 'brush', 'title' => '3. Design & Build', 'text' => 'We design and develop your responsive, SEO-ready website and share it for review, with revisions included in your package.'],
                            ['icon' => 'rocket', 'title' => '4. Launch & Support', 'text' => 'We launch your site, hand over full ownership, and support you after go-live so you\'re never left stuck.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Process FAQ',
                        'heading' => 'What to expect along the way',
                        'items' => [
                            ['question' => 'What do you need from me to get started?', 'answer' => 'Your logo and brand colours if you have them, the text and images for your pages (we can guide you), and examples of sites you like. Don\'t have everything ready? We\'ll help you organise it.'],
                            ['question' => 'How many revisions do I get?', 'answer' => 'Each package includes a set number of revision rounds — 2 for Starter, 3 for Business and 5 for Premium — so we can refine the design until it\'s right.'],
                            ['question' => 'How do payments work?', 'answer' => 'Projects are quoted at a fixed price before we begin. Payment terms are agreed on your review call, and prices are one-time (not monthly).'],
                            ['question' => 'What happens after launch?', 'answer' => 'You receive full ownership of your website and files. Business and Premium packages include free technical support (3 and 6 months), and ongoing care can be arranged afterwards.'],
                            ['question' => 'How long does the whole process take?', 'answer' => 'Most projects go from kickoff to launch in about 1 to 3 weeks, depending on your package and how quickly you share content and feedback. We confirm a clear timeline on your review call.'],
                            ['question' => 'Do I have to pay anything for the review call?', 'answer' => 'No. The 15-minute review call is free and carries no obligation. We only agree a fixed price after it, and work begins once you are happy to proceed.'],
                            ['question' => 'What if I do not have content or images ready?', 'answer' => 'That is completely normal. We guide you on what each page needs, help structure your text, and can advise on photography or suitable stock imagery so your site still looks professional.'],
                            ['question' => 'Can I request changes during the build?', 'answer' => 'Yes. We share the design for review and your package includes revision rounds, so you can give feedback and we refine the site before it goes live.'],
                            ['question' => 'Will I be able to update the website myself?', 'answer' => 'Depending on your build, we can set up an easy-to-edit content system and show you how to update text, images and pages yourself. If you prefer, we can also handle updates for you.'],
                            ['question' => 'What if I am not happy with the design?', 'answer' => 'Your package includes revision rounds specifically so we can adjust the design until it feels right. We work collaboratively and keep refining within the agreed scope.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- FAQ
            [
                'title' => 'FAQ',
                'slug' => 'faq',
                'excerpt' => 'Answers to the most common questions about pricing, timelines, ownership, hosting, SEO and support.',
                'seo' => [
                    'title' => 'Frequently Asked Questions About Our Websites',
                    'description' => 'Clear answers on website pricing, delivery times, ownership, hosting and domains, SEO, revisions, payments and support — everything you need before getting started.',
                    'focus_keyword' => 'website design FAQ',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'FAQ',
                        'heading' => 'Everything you want to know, up front',
                        'width' => 'narrow',
                        'body' => '<p>Honest answers to the questions we hear most. Can\'t find yours? <a href="/contact">Get in touch</a> and we\'ll reply quickly — no pressure, no sales scripts.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Answers',
                        'heading' => 'Common questions',
                        'items' => [
                            ['question' => 'How much does a website cost?', 'answer' => 'Our fixed packages are $199 (Starter, 5 pages), $299 (Business, 10 pages) and $599 (Premium, 20 pages). E-commerce and advanced projects are quoted individually. Prices are one-time, in USD, with no monthly fees.'],
                            ['question' => 'How long does it take to build my website?', 'answer' => 'Typical delivery is about 7 days for Starter, 12 days for Business and 3 weeks for Premium, measured from when you provide your content. Timelines are confirmed on your review call.'],
                            ['question' => 'Do I own my website and its content?', 'answer' => 'Yes, completely. When your site launches you own the website, the code and all content. There is no lock-in and no monthly ransom to keep it online.'],
                            ['question' => 'Do you provide hosting and a domain?', 'answer' => 'We focus on design and development rather than reselling hosting, so you keep your website in your own name and host it wherever you prefer. We\'ll guide you through choosing a reliable host and connecting your domain at no extra charge.'],
                            ['question' => 'Will my website work on mobile phones?', 'answer' => 'Always. Every website we build is fully responsive and tested across phones, tablets and desktops, with fast load times and accessible, readable layouts.'],
                            ['question' => 'Is my website good for SEO?', 'answer' => 'Yes. Each build includes on-page SEO fundamentals: clean titles and meta descriptions, logical headings, fast performance, an XML sitemap and structured data, so search engines can crawl and understand your pages.'],
                            ['question' => 'How many changes can I request?', 'answer' => 'Each package includes revision rounds (2 for Starter, 3 for Business, 5 for Premium) so we can refine the design. Additional changes after that can be arranged affordably.'],
                            ['question' => 'What if I need help after launch?', 'answer' => 'Business and Premium packages include 3 and 6 months of free technical support respectively. After that, ongoing care and updates are available whenever you need them.'],
                            ['question' => 'Which countries do you work with?', 'answer' => 'Every country. We are a remote-first studio working with businesses all over the world. All communication is online, prices are shown in USD, and your location is never a barrier.'],
                            ['question' => 'How do I get a quote or get started?', 'answer' => 'Share your requirements through our short project form. We reply quickly with a free quote and a 15-minute review call to confirm scope, timeline and a fixed price before any work begins.'],
                        ],
                    ]],
                ],
            ],

            // ================================================================ SERVICE DETAIL PAGES
            // ---------------------------------------------------------------- WEBSITE DESIGN
            [
                'title' => 'Website Design Services',
                'slug' => 'website-design',
                'excerpt' => 'Custom, mobile-first website design that builds trust and turns visitors into enquiries — at a clear fixed price.',
                'seo' => [
                    'title' => 'Website Design Services — Affordable & Mobile-First',
                    'description' => 'Professional, custom website design for small businesses worldwide. Mobile-first, fast, conversion-focused and SEO-ready — at honest fixed prices from $199.',
                    'focus_keyword' => 'website design services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Website Design',
                        'heading' => 'Design that earns trust in the first five seconds',
                        'width' => 'normal',
                        'body' => '<p>Your website is often the first impression a customer has of your business — and they decide whether to stay within seconds. We design clean, modern, on-brand websites that load fast, read clearly on any device, and guide visitors towards one obvious next step: getting in touch.</p>'
                            .'<p>Every design is built around <em>your</em> goals rather than a generic template. We keep the process simple and the pricing fixed, so you always know what you\'re getting and what it costs. Prefer to see the numbers first? <a href="/pricing">Compare our packages</a>, learn <a href="/how-it-works">how we work</a>, or <a href="/contact">tell us about your project</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What\'s Included',
                        'heading' => 'What you get with a website design project',
                        'items' => [
                            ['icon' => 'brush', 'title' => 'Custom, On-Brand Design', 'text' => 'A layout shaped around your brand and audience — not a recycled template everyone else is using.'],
                            ['icon' => 'mobile', 'title' => 'Mobile-First & Responsive', 'text' => 'Designed for phones first, then tablets and desktops, so it looks right on every screen.'],
                            ['icon' => 'target', 'title' => 'Conversion-Focused Layout', 'text' => 'Clear calls to action and a logical journey that turns visitors into enquiries and sales.'],
                            ['icon' => 'gauge', 'title' => 'Fast & Accessible', 'text' => 'Optimised images, lean code and readable, accessible design that respects Core Web Vitals.'],
                            ['icon' => 'search', 'title' => 'SEO-Ready Foundations', 'text' => 'Clean structure, headings, titles and meta tags so search engines can understand your pages.'],
                            ['icon' => 'shield', 'title' => 'Full Ownership', 'text' => 'The finished website and its code are yours to keep and host anywhere — no lock-in.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Design FAQ',
                        'heading' => 'Common questions about website design',
                        'items' => [
                            ['question' => 'Do you design from scratch or use templates?', 'answer' => 'We design around your brand and content rather than dropping you into a rigid template. The result is a site that reflects your business and leaves room to grow.'],
                            ['question' => 'Will my website work on phones and tablets?', 'answer' => 'Yes. Every design is mobile-first and tested across phones, tablets and desktops, with fast load times and readable, accessible layouts.'],
                            ['question' => 'How many design revisions are included?', 'answer' => 'Each package includes revision rounds (2 for Starter, 3 for Business, 5 for Premium) so we can refine the design until it feels right.'],
                            ['question' => 'Can you redesign my existing website instead?', 'answer' => 'Absolutely. We also offer a dedicated website redesign service that modernises your current site while protecting your existing URLs and search rankings.'],
                            ['question' => 'How much does website design cost?', 'answer' => 'Design is included in our fixed packages, which start at $199 for a 5-page Starter site. You can compare Starter, Business and Premium on our pricing page, or request a custom quote for larger projects.'],
                            ['question' => 'How long does the design take?', 'answer' => 'Most sites are designed and built in about 1 to 3 weeks depending on the package and how quickly content and feedback are provided. We confirm your timeline on the review call.'],
                            ['question' => 'Do you design for conversions, not just looks?', 'answer' => 'Yes. A beautiful site that does not generate enquiries has failed. We design clear calls to action and a logical journey so visitors are guided towards contacting you or buying.'],
                            ['question' => 'Will my design be SEO-friendly?', 'answer' => 'Yes. Every design is built on clean structure with proper headings, titles and meta tags, fast performance and mobile-first layouts, so search engines can crawl and understand your pages.'],
                            ['question' => 'Can you match my existing branding?', 'answer' => 'Of course. We work with your logo, colours and fonts to keep everything on brand. If your branding needs a refresh, we can help define a simple, consistent look.'],
                            ['question' => 'Do you provide the images and content?', 'answer' => 'You provide the core information and any brand images, and we help structure and present them well. We can advise on suitable stock imagery, and copywriting can be arranged on request.'],
                        ],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'Website design at a clear fixed price',
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- E-COMMERCE DEVELOPMENT
            [
                'title' => 'E-Commerce Website Development',
                'slug' => 'ecommerce-website-development',
                'excerpt' => 'Sell online with a fast, secure store — clear product pages, smooth checkout and a dashboard you can run yourself.',
                'seo' => [
                    'title' => 'E-Commerce Website Development — Start Selling Online',
                    'description' => 'Affordable e-commerce website development for small businesses worldwide. Secure checkout, clear product pages, mobile shopping and a dashboard you control.',
                    'focus_keyword' => 'ecommerce website development',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'E-Commerce',
                        'heading' => 'An online store built to sell, not just to look nice',
                        'width' => 'normal',
                        'body' => '<p>Selling online should feel effortless for your customers and manageable for you. We build e-commerce websites with clear product pages, a frictionless checkout, and a dashboard you can actually run yourself — no developer needed for day-to-day updates.</p>'
                            .'<p>Because every store is different, e-commerce projects are scoped as <a href="/pricing">custom builds</a> so we can plan your products, payments, shipping and tax properly. Tell us what you want to sell and we\'ll prepare a tailored plan — <a href="/contact">request a free quote</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What\'s Included',
                        'heading' => 'Everything your store needs to take orders',
                        'items' => [
                            ['icon' => 'layout', 'title' => 'Clear Product Catalogue', 'text' => 'Well-structured product and category pages with images, descriptions and prices that convert.'],
                            ['icon' => 'shield', 'title' => 'Secure Checkout', 'text' => 'A smooth, trustworthy checkout with secure, PCI-compliant payment handling.'],
                            ['icon' => 'trending', 'title' => 'Payments & Shipping', 'text' => 'Connect popular payment gateways and set up shipping and tax rules that fit your business.'],
                            ['icon' => 'cursor', 'title' => 'Self-Serve Dashboard', 'text' => 'Add products, update stock and manage orders yourself from an easy admin panel.'],
                            ['icon' => 'mobile', 'title' => 'Built for Mobile Shoppers', 'text' => 'Most shopping happens on phones — your store is fast and effortless to use on any device.'],
                            ['icon' => 'search', 'title' => 'SEO for Products', 'text' => 'Clean URLs, structured data and fast pages so your products can be found on Google.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'E-Commerce FAQ',
                        'heading' => 'Common questions about online stores',
                        'items' => [
                            ['question' => 'How much does an online store cost?', 'answer' => 'E-commerce sites are quoted individually because scope varies a lot — number of products, payment methods, shipping rules and integrations. We agree a clear fixed price before any work begins.'],
                            ['question' => 'Which payment methods can you support?', 'answer' => 'We can integrate widely used, secure payment gateways so you can accept cards and popular wallets. We\'ll recommend the best fit for your country and customers.'],
                            ['question' => 'Can I manage products myself afterwards?', 'answer' => 'Yes. You get an easy dashboard to add products, edit prices, manage stock and process orders without needing a developer.'],
                            ['question' => 'Will my store work internationally?', 'answer' => 'Yes — we build for a global audience, with fast performance worldwide and mobile-first design. We can set up the currencies, shipping and tax rules your markets need.'],
                            ['question' => 'How many products can I sell?', 'answer' => 'From a handful to a large catalogue. We scope the product structure, categories and filtering around your range so the store stays fast and easy to shop as it grows.'],
                            ['question' => 'Will customers be able to check out on their phones?', 'answer' => 'Yes. Most online shopping now happens on mobile, so your store is built mobile-first with a fast, simple checkout that works smoothly on phones, tablets and desktops.'],
                            ['question' => 'Do you set up shipping and tax rules?', 'answer' => 'Yes. We configure the shipping methods, rates and tax rules that fit your business and the countries you sell to, so orders are calculated correctly at checkout.'],
                            ['question' => 'Is the store secure for payments?', 'answer' => 'Yes. Payments are handled through secure, PCI-compliant gateways over HTTPS, so card details are processed safely and never stored insecurely on your site.'],
                            ['question' => 'Can I run discounts and promotions?', 'answer' => 'In most cases, yes — discount codes, sale prices and offers can be included depending on the platform we agree. We scope the promotions you need as part of the build.'],
                            ['question' => 'Which platform will my store be built on?', 'answer' => 'We recommend the platform that best fits your products, budget and how you want to manage the store, and explain the trade-offs honestly. Whatever we build, you own it.'],
                        ],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'Start with a package or request a custom store',
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- WEBSITE REDESIGN
            [
                'title' => 'Website Redesign Services',
                'slug' => 'website-redesign',
                'excerpt' => 'Turn an outdated, slow or hard-to-edit website into a modern, fast, high-converting one — without losing your SEO.',
                'seo' => [
                    'title' => 'Website Redesign Services — Modernise Without Losing SEO',
                    'description' => 'Redesign your outdated website into a fast, modern, mobile-friendly site that converts — while preserving your existing URLs and search rankings. Fixed pricing.',
                    'focus_keyword' => 'website redesign services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Website Redesign',
                        'heading' => 'A modern website — without losing what already works',
                        'width' => 'normal',
                        'body' => '<p>If your current website looks dated, loads slowly, is painful to edit, or simply isn\'t bringing in enquiries, a redesign can transform it. The worry we hear most is "will I lose my Google rankings?" — and the answer, done properly, is no.</p>'
                            .'<p>We rebuild your site to be fast, mobile-friendly and conversion-focused while carefully preserving your existing URLs (or mapping them with 301 redirects) so your hard-won SEO carries over. <a href="/contact">Share your current site</a> and we\'ll tell you honestly what\'s worth keeping, what to improve, and what it will cost.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What\'s Included',
                        'heading' => 'What a redesign gives you',
                        'items' => [
                            ['icon' => 'brush', 'title' => 'A Modern, Fresh Design', 'text' => 'A contemporary, on-brand look that builds trust and reflects where your business is today.'],
                            ['icon' => 'search', 'title' => 'SEO Preserved', 'text' => 'We keep your URLs where possible and set up 301 redirects where not, so rankings and traffic carry over.'],
                            ['icon' => 'gauge', 'title' => 'Much Faster Performance', 'text' => 'Lean, modern code and optimised images fix the slow load times that cost you visitors.'],
                            ['icon' => 'mobile', 'title' => 'Fully Mobile-Friendly', 'text' => 'A responsive rebuild so your site finally works properly for the majority on phones.'],
                            ['icon' => 'target', 'title' => 'Clearer Conversions', 'text' => 'A rethought layout and calls to action that turn more of your existing traffic into enquiries.'],
                            ['icon' => 'layout', 'title' => 'Content Carried Over', 'text' => 'We migrate your existing content and improve it, so nothing important gets left behind.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Redesign FAQ',
                        'heading' => 'Common questions about redesigns',
                        'items' => [
                            ['question' => 'Will I lose my Google rankings if I redesign?', 'answer' => 'Not when it\'s handled carefully. We preserve your existing URL structure where possible and add 301 redirects where pages move, so search engines pass your authority to the new pages.'],
                            ['question' => 'Can you keep my existing content and images?', 'answer' => 'Yes. We migrate your current content and assets, and improve the structure, copy and imagery where it helps.'],
                            ['question' => 'My site is on another platform — can you still help?', 'answer' => 'In most cases, yes. Tell us where your site is hosted and built, and we\'ll confirm what\'s possible on your review call.'],
                            ['question' => 'How long does a redesign take?', 'answer' => 'Similar to a new build — roughly 1 to 3 weeks depending on size — assuming access and content are ready. The stages mirror our standard four-step process.'],
                            ['question' => 'How do I know if I need a redesign?', 'answer' => 'Common signs are a dated look, slow loading, a site that is not mobile-friendly, pages that are hard to edit, or simply too few enquiries. If any of these sound familiar, a redesign is usually worthwhile.'],
                            ['question' => 'How much does a redesign cost?', 'answer' => 'We agree a fixed price after reviewing your current site and goals. Costs are in line with our standard packages, and you will know the full price before any work begins.'],
                            ['question' => 'Will my website be offline during the redesign?', 'answer' => 'No. We build and test the new site alongside your live one, then switch over at launch, so your existing website keeps working until the new one is ready.'],
                            ['question' => 'Can you make my site load faster?', 'answer' => 'Yes. Slow performance is one of the most common reasons for a redesign. We rebuild with lean code and optimised images to improve your Core Web Vitals and overall speed.'],
                            ['question' => 'Will I keep my domain and email?', 'answer' => 'Yes. Your domain and email stay yours. We only rebuild the website, and we help you point the domain to the new site so nothing is disrupted.'],
                            ['question' => 'Can you redesign just part of my site?', 'answer' => 'Yes. We can refresh key pages or your whole site, depending on what you need and your budget. Tell us your priorities and we will recommend the most sensible scope.'],
                        ],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'Redesign at a clear fixed price',
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- WEBSITE MAINTENANCE
            [
                'title' => 'Website Maintenance & Support',
                'slug' => 'website-maintenance',
                'excerpt' => 'Keep your website fast, secure and up to date with friendly, on-demand maintenance and support — no lock-in.',
                'seo' => [
                    'title' => 'Website Maintenance & Support Services',
                    'description' => 'Affordable website maintenance and support: updates, security patches, backups, fixes and content changes that keep your site fast, secure and working. No lock-in.',
                    'focus_keyword' => 'website maintenance services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Care & Support',
                        'heading' => 'Keep your website healthy after launch',
                        'width' => 'normal',
                        'body' => '<p>A website isn\'t "finished" at launch — it needs occasional care to stay fast, secure and current. Whether you want hands-off peace of mind or just someone reliable to call when something needs changing, we keep your site in good shape so you can focus on your business.</p>'
                            .'<p>Business and Premium packages include free technical support (3 and 6 months), and ongoing care can be arranged affordably after that — with no long lock-in contracts. <a href="/contact">Tell us what you need</a> and we\'ll suggest the right level of support.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What\'s Included',
                        'heading' => 'What ongoing maintenance covers',
                        'items' => [
                            ['icon' => 'shield', 'title' => 'Updates & Security', 'text' => 'Keep software and components patched so your site stays secure and reliable.'],
                            ['icon' => 'clock', 'title' => 'Regular Backups', 'text' => 'Scheduled backups so your site can be restored quickly if anything ever goes wrong.'],
                            ['icon' => 'bolt', 'title' => 'Fixes & Small Tweaks', 'text' => 'Quick fixes, edits and small improvements handled without the fuss.'],
                            ['icon' => 'gauge', 'title' => 'Speed & Uptime Checks', 'text' => 'Periodic performance and availability checks to catch issues before your visitors do.'],
                            ['icon' => 'layout', 'title' => 'Content Updates', 'text' => 'New pages, offers, images or text updated for you whenever your business changes.'],
                            ['icon' => 'phone', 'title' => 'Friendly Support', 'text' => 'A real person to talk to — no call-centre scripts, no being left stuck.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Support FAQ',
                        'heading' => 'Common questions about maintenance',
                        'items' => [
                            ['question' => 'Do I have to sign a long contract?', 'answer' => 'No. We keep things flexible — use support when you need it. Business and Premium packages include a free support period, and ongoing care is available without long lock-in.'],
                            ['question' => 'What if I only need occasional changes?', 'answer' => 'That\'s fine. You can reach out as and when you need an update or fix, and we\'ll quote small jobs fairly.'],
                            ['question' => 'Can you maintain a site you didn\'t build?', 'answer' => 'Often yes. Share details of your current website and we\'ll let you know what we can support.'],
                            ['question' => 'Does maintenance include hosting?', 'answer' => 'We focus on care and updates rather than reselling hosting, so your site stays in your own name. We\'re happy to help you with your host when needed.'],
                            ['question' => 'How much does ongoing maintenance cost?', 'answer' => 'It is kept affordable and scoped to what you actually need. Business and Premium packages include a free support period, after which ongoing care is available without long lock-in contracts.'],
                            ['question' => 'How quickly do you respond to issues?', 'answer' => 'We prioritise fixes so your site keeps working. Response times are agreed with you, and urgent problems such as a site being down are handled as a priority.'],
                            ['question' => 'Do you take regular backups?', 'answer' => 'Yes. We schedule regular backups so your website can be restored quickly if anything ever goes wrong, giving you peace of mind.'],
                            ['question' => 'Will you keep my site secure and up to date?', 'answer' => 'Yes. We apply software updates and security patches and handle the security basics, so your site stays protected and reliable over time.'],
                            ['question' => 'Can you make content updates for me?', 'answer' => 'Absolutely. New pages, offers, images or text changes can all be handled for you whenever your business changes, so your site always stays current.'],
                            ['question' => 'What happens if my website goes down?', 'answer' => 'We help investigate the cause and restore your site, including from a recent backup if needed, to get you back online as quickly as possible.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- SEO SERVICES
            [
                'title' => 'On-Page & Technical SEO Services',
                'slug' => 'seo-services',
                'excerpt' => 'The on-page and technical SEO foundations that help your website get found on Google — set up properly from day one.',
                'seo' => [
                    'title' => 'On-Page & Technical SEO Services for Small Business',
                    'description' => 'On-page and technical SEO for small-business websites: titles, meta, clean structure, schema, speed and sitemaps — the foundations that help Google find and understand you.',
                    'focus_keyword' => 'on-page SEO services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'SEO',
                        'heading' => 'Get the SEO foundations right from the start',
                        'width' => 'normal',
                        'body' => '<p>Great SEO starts with the basics done well. Before you spend on ads or link-building, your website needs a solid on-page and technical foundation so search engines can crawl, understand and index your pages. We build that foundation into every site — and can set it up on an existing one too.</p>'
                            .'<p>We\'re honest about what SEO can and can\'t do: no one can guarantee a #1 ranking, and anyone who promises that is best avoided. What we <em>can</em> do is remove the technical barriers and give your genuinely helpful content the best chance to rank over time. New to this? Start with our guides on <a href="/blog/7-on-page-seo-basics-every-new-website-needs">on-page SEO basics</a> and <a href="/blog/local-seo-basics-how-small-businesses-show-up-on-google-maps">local SEO</a>, or <a href="/contact">ask us about your site</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What\'s Included',
                        'heading' => 'The SEO foundations we set up',
                        'items' => [
                            ['icon' => 'search', 'title' => 'Keyword-Aware Content', 'text' => 'Pages structured around what your customers actually search for — written for people first.'],
                            ['icon' => 'code', 'title' => 'Titles & Meta Tags', 'text' => 'Unique, compelling title tags and meta descriptions on every page to improve click-through.'],
                            ['icon' => 'layout', 'title' => 'Clean URLs & Structure', 'text' => 'Logical, readable URLs and a clear heading hierarchy that search engines can follow.'],
                            ['icon' => 'star', 'title' => 'Structured Data (Schema)', 'text' => 'Organization, breadcrumb, article and FAQ schema so search engines understand your content.'],
                            ['icon' => 'gauge', 'title' => 'Speed & Core Web Vitals', 'text' => 'Fast-loading, stable pages — a real ranking and conversion factor, not an afterthought.'],
                            ['icon' => 'map', 'title' => 'Sitemap & Indexing', 'text' => 'An XML sitemap, robots.txt and canonical tags so your pages get discovered and indexed.'],
                        ],
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'SEO FAQ',
                        'heading' => 'Common questions about SEO',
                        'items' => [
                            ['question' => 'Can you guarantee a #1 ranking on Google?', 'answer' => 'No — and you should be cautious of anyone who does. Rankings depend on your content, competition and many factors outside any agency\'s control. We build the technical foundation and helpful content that give you the best possible chance to rank over time.'],
                            ['question' => 'Is SEO included when you build my website?', 'answer' => 'Yes. On-page and technical SEO fundamentals — titles, meta, clean structure, schema, speed and a sitemap — are included with every build at no extra cost.'],
                            ['question' => 'Do you offer ongoing SEO campaigns?', 'answer' => 'The foundational setup is included; ongoing content and SEO work (such as new articles and continued optimisation) can be arranged on request. Tell us your goals and we\'ll suggest a sensible, honest plan.'],
                            ['question' => 'How long does SEO take to work?', 'answer' => 'SEO is a long game. Technical fixes can help quickly, but ranking for competitive terms usually takes months of consistent, helpful content. We\'ll set realistic expectations up front.'],
                            ['question' => 'What is on-page SEO?', 'answer' => 'On-page SEO is the work done on your own pages — optimising titles, meta descriptions, headings, content and internal links — so search engines and visitors can clearly understand what each page is about.'],
                            ['question' => 'What is technical SEO?', 'answer' => 'Technical SEO covers the foundations that let search engines crawl and index your site: fast performance, mobile-friendliness, clean URLs, structured data, an XML sitemap and a sensible robots setup.'],
                            ['question' => 'Can you set up Google Search Console and Analytics?', 'answer' => 'Yes. We can help set up and verify Google Search Console and connect analytics so you can see how your site performs in search and understand your visitors.'],
                            ['question' => 'Will my site show up in local and Google Maps searches?', 'answer' => 'We set up the local SEO basics that help you appear for nearby searches, and we can guide you on your Google Business Profile. See our blog guide on local SEO for the essentials.'],
                            ['question' => 'Does website speed affect SEO?', 'answer' => 'Yes. Core Web Vitals — which measure loading, interactivity and visual stability — are a genuine ranking factor and strongly affect conversions, so we build every site to be fast and stable.'],
                            ['question' => 'Can you improve SEO on my existing website?', 'answer' => 'Yes. We can review your current site, fix technical issues and set up the on-page foundations, even if we did not originally build it. Tell us your site and goals and we will advise honestly.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- BUSINESS AUTOMATION
            [
                'title' => 'Business Automation',
                'slug' => 'business-automation',
                'excerpt' => 'Automate repetitive tasks and connect your tools so your business runs itself — fewer manual steps, fewer errors, more time back.',
                'seo' => [
                    'title' => 'Business Automation Services — Save Time & Cut Errors',
                    'description' => 'Automate repetitive work, connect your apps and streamline workflows with custom business automation. Save hours every week and reduce costly manual errors.',
                    'focus_keyword' => 'business automation services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Business Automation',
                        'heading' => 'Let software handle the repetitive work',
                        'width' => 'normal',
                        'body' => '<p>Every business has tasks that eat hours and add nothing: copying data between apps, chasing follow-ups, sending the same reports, re-typing orders. Business automation hands those jobs to software so they happen instantly, accurately and on their own — freeing your team for work that actually grows the business.</p>'
                            .'<p>We map your current process, find the biggest time-drains, and build reliable automations around the tools you already use. Tell us where your day disappears and we will show you what can run itself — <a href="/contact">request a free quote</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Automate',
                        'heading' => 'Automation that pays for itself',
                        'items' => [
                            ['icon' => 'bolt', 'title' => 'Workflow Automation', 'text' => 'Automate multi-step processes so tasks happen on their own, in the right order, every time.'],
                            ['icon' => 'share', 'title' => 'App & Tool Integration', 'text' => 'Connect the apps you already use so data flows between them without manual copying.'],
                            ['icon' => 'gauge', 'title' => 'Automated Reports & Alerts', 'text' => 'Get the numbers and notifications you need, generated and delivered automatically.'],
                            ['icon' => 'layout', 'title' => 'Data Entry & Sync', 'text' => 'Stop re-typing data — records are created and kept in sync across your systems.'],
                            ['icon' => 'clock', 'title' => 'Scheduling & Reminders', 'text' => 'Automatic reminders, follow-ups and scheduled tasks so nothing slips through.'],
                            ['icon' => 'trending', 'title' => 'Scales With You', 'text' => 'Start with one process and add more as you grow — your automations grow too.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'From busywork to done-for-you in four steps',
                        'items' => [
                            ['icon' => 'search', 'title' => '1. Map your process', 'text' => 'We walk through how the task is done today and pinpoint exactly where the time and errors come from.'],
                            ['icon' => 'target', 'title' => '2. Design the automation', 'text' => 'We plan the triggers, steps and tools involved and agree a clear fixed price before any build begins.'],
                            ['icon' => 'bolt', 'title' => '3. Build & test', 'text' => 'We build the workflow, connect your apps and test it on real data so it runs reliably from day one.'],
                            ['icon' => 'rocket', 'title' => '4. Launch & monitor', 'text' => 'We go live with logging and alerts in place, then refine and add more automations as you grow.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why Automate',
                        'heading' => 'Give your team their hours back',
                        'width' => 'normal',
                        'body' => '<p>Manual admin is expensive in ways that never show up on an invoice: missed follow-ups, duplicated data, slow quotes and the mental load of remembering every step. Business process automation removes that drag so your people focus on customers, sales and the work only humans can do — while repetitive tasks run quietly in the background, accurately, every single time.</p>'
                            .'<p>Automation works best when your tools already talk to each other and your data is clean, so we often pair it with <a href="/api-integration">API integration</a>, a well-structured <a href="/crm-development">CRM</a> and <a href="/ai-agents-chatbots">AI agents</a> that handle enquiries end to end. Not sure where to start? <a href="/contact">Tell us where your day disappears</a> and we will recommend the automations with the fastest payback.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Automation FAQ',
                        'heading' => 'Common questions about business automation',
                        'items' => [
                            ['question' => 'What is business automation?', 'answer' => 'Using software to handle repetitive manual tasks — like data entry, follow-ups, reports and syncing between apps — so your team spends time on work that matters instead.'],
                            ['question' => 'What kinds of tasks can you automate?', 'answer' => 'Lead follow-ups, invoicing, data entry, report generation, reminders, file handling, and moving data between your website, CRM, spreadsheets and other tools.'],
                            ['question' => 'Which tools can you connect?', 'answer' => 'We work with popular platforms and automation tools, such as Zapier, Make and direct APIs, to connect the apps you already use.'],
                            ['question' => 'Will automation replace my staff?', 'answer' => 'No. It removes the boring, repetitive parts of the day so your team can focus on customers and higher-value work.'],
                            ['question' => 'How much time can automation save?', 'answer' => 'It varies, but many businesses save several hours a week per process. We identify the highest-impact tasks first so you see a return quickly.'],
                            ['question' => 'Is it safe and reliable?', 'answer' => 'Yes. We build with error handling, logging and alerts so you know automations are running and get notified if anything ever needs attention.'],
                            ['question' => 'How much does automation cost?', 'answer' => 'It depends on the number and complexity of workflows. We scope your needs and agree a clear fixed price before starting.'],
                            ['question' => 'Can you automate my existing website or CRM?', 'answer' => 'Usually yes. Tell us which tools you use and we will map out exactly what can be automated.'],
                            ['question' => 'How long does it take to set up?', 'answer' => 'Simple automations can be live in days; larger, multi-step workflows take longer. We confirm a timeline up front.'],
                            ['question' => 'How do I get started?', 'answer' => 'Share your current process and the tasks that eat your time. We will recommend the best automations and give you a fixed price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- AI AGENTS & CHATBOTS
            [
                'title' => 'AI Agents & Chatbots',
                'slug' => 'ai-agents-chatbots',
                'excerpt' => 'Custom AI agents and chatbots that answer questions, capture leads and support customers 24/7 — on your website and messaging channels.',
                'seo' => [
                    'title' => 'AI Agents & Chatbot Development — 24/7 Support & Leads',
                    'description' => 'Custom AI agents and chatbots that handle FAQs, qualify leads and support customers around the clock — trained on your business and integrated with your tools.',
                    'focus_keyword' => 'AI chatbot development',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'AI Agents & Chatbots',
                        'heading' => 'AI assistants that work around the clock',
                        'width' => 'normal',
                        'body' => '<p>Most enquiries come in when you are busy or asleep — and a slow reply is a lost customer. A custom AI agent answers instantly, 24/7, in natural language: it handles common questions, qualifies visitors, captures leads and books calls, then hands over to a human when it matters.</p>'
                            .'<p>We train your agent on your own services, pricing and documents so it gives accurate, on-brand answers — not generic replies — and connect it to your website and messaging channels. <a href="/contact">Tell us what you want it to handle</a> and we will propose a plan.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What You Get',
                        'heading' => 'A smart assistant for sales and support',
                        'items' => [
                            ['icon' => 'star', 'title' => 'Trained on Your Business', 'text' => 'Answers from your services, pricing and docs — accurate and on-brand, not generic replies.'],
                            ['icon' => 'target', 'title' => '24/7 Lead Capture', 'text' => 'Qualifies visitors and collects their details around the clock, even while you sleep.'],
                            ['icon' => 'phone', 'title' => 'Website & Channel Chatbots', 'text' => 'Deploy on your website and messaging channels for instant, consistent answers.'],
                            ['icon' => 'users', 'title' => 'Smooth Human Handoff', 'text' => 'Hands over to you or your team when a real person is needed — no dead ends.'],
                            ['icon' => 'map', 'title' => 'Multilingual', 'text' => 'Chats with customers in multiple languages, perfect for a global audience.'],
                            ['icon' => 'shield', 'title' => 'Secure & Private', 'text' => 'Built with privacy in mind, connecting only the data the agent needs to do its job.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'Your AI assistant, live in four steps',
                        'items' => [
                            ['icon' => 'star', 'title' => '1. Learn your business', 'text' => 'We gather your services, pricing, FAQs and documents so the agent answers from real, accurate information.'],
                            ['icon' => 'target', 'title' => '2. Design the conversations', 'text' => 'We map the questions to handle, when to capture a lead and the moment to hand over to a human.'],
                            ['icon' => 'bolt', 'title' => '3. Build & train', 'text' => 'We build the agent, connect your website and channels, and test its answers until they are accurate and on-brand.'],
                            ['icon' => 'rocket', 'title' => '4. Launch & improve', 'text' => 'We go live, watch real conversations and keep sharpening the answers so it gets better over time.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why AI Agents',
                        'heading' => 'Answer every customer the moment they ask',
                        'width' => 'normal',
                        'body' => '<p>Speed wins deals. Studies of online enquiries consistently show that the business which replies first usually wins the customer — yet most enquiries arrive after hours or when your team is busy. A custom AI chatbot closes that gap: it greets every visitor instantly, answers questions in natural language, qualifies the serious buyers and books them in, day or night, without adding headcount.</p>'
                            .'<p>An AI agent is most powerful when it is connected to the rest of your business, so we often deploy it alongside <a href="/whatsapp-omnichannel">WhatsApp and omnichannel messaging</a>, push qualified leads straight into your <a href="/crm-development">CRM</a>, and trigger <a href="/business-automation">automated follow-ups</a>. <a href="/contact">Tell us what you want it to handle</a> — support, sales or both — and we will propose a plan.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'AI FAQ',
                        'heading' => 'Common questions about AI agents',
                        'items' => [
                            ['question' => 'What is an AI agent or chatbot?', 'answer' => 'A smart assistant on your website or channels that understands questions in natural language and answers instantly, around the clock.'],
                            ['question' => 'Will it be trained on my business?', 'answer' => 'Yes. We train it on your services, pricing, FAQs and documents so it answers accurately, rather than giving generic responses.'],
                            ['question' => 'Can it capture leads?', 'answer' => 'Yes. It can qualify visitors, collect their details and pass hot leads straight to you or into your CRM.'],
                            ['question' => 'What happens if it cannot answer something?', 'answer' => 'It hands over to a human smoothly, and can take a message or book a call when you are offline, so no enquiry is lost.'],
                            ['question' => 'Which channels can it work on?', 'answer' => 'Your website, and messaging channels such as WhatsApp and Messenger, depending on your setup and goals.'],
                            ['question' => 'Does it support multiple languages?', 'answer' => 'Yes. It can chat with customers in several languages, which is ideal if you serve a global audience.'],
                            ['question' => 'Is my data secure?', 'answer' => 'Yes. We follow privacy best practices and connect only the data the agent needs to do its job.'],
                            ['question' => 'Will it sound robotic?', 'answer' => 'No. We tune the tone to match your brand so the agent feels helpful and human.'],
                            ['question' => 'How much does an AI agent cost?', 'answer' => 'It depends on scope and the channels and integrations you need. We agree a fixed price after understanding your goals.'],
                            ['question' => 'How do I get started?', 'answer' => 'Tell us what you want the agent to handle — support, sales or both — and we will propose a plan and a price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- CRM DEVELOPMENT
            [
                'title' => 'CRM Development & Integration',
                'slug' => 'crm-development',
                'excerpt' => 'Set up, customise or connect a CRM so every lead and customer is tracked, followed up and never lost.',
                'seo' => [
                    'title' => 'CRM Development & Integration — Never Lose a Lead',
                    'description' => 'CRM setup, customisation and integration that captures every lead, automates follow-ups and gives you one clear view of your customers and sales pipeline.',
                    'focus_keyword' => 'CRM development and integration',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'CRM Solutions',
                        'heading' => 'One clear view of every lead and customer',
                        'width' => 'normal',
                        'body' => '<p>If leads live in your inbox, a notebook and three different apps, some of them are quietly slipping away. A well-set-up CRM puts every lead, customer and conversation in one place, reminds you to follow up, and shows you exactly where each deal stands.</p>'
                            .'<p>We set up a new CRM or improve the one you have, connect it to your website so enquiries arrive automatically, and automate the follow-ups that win business. <a href="/contact">Tell us how you handle leads today</a> and we will design a setup that fixes the gaps.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What You Get',
                        'heading' => 'A CRM that your team will actually use',
                        'items' => [
                            ['icon' => 'layout', 'title' => 'CRM Setup & Customisation', 'text' => 'A new CRM or a tune-up of your current one, shaped around how you actually sell.'],
                            ['icon' => 'target', 'title' => 'Lead Capture From Your Site', 'text' => 'Website enquiries land in your CRM instantly, with no manual entry.'],
                            ['icon' => 'trending', 'title' => 'Pipeline & Deal Tracking', 'text' => 'See every opportunity and its stage at a glance, so nothing stalls or gets forgotten.'],
                            ['icon' => 'clock', 'title' => 'Automated Follow-ups', 'text' => 'Reminders and email sequences so every lead is followed up on time.'],
                            ['icon' => 'share', 'title' => 'Integrations', 'text' => 'Connect email, calendar, WhatsApp, invoicing and more to your CRM.'],
                            ['icon' => 'gauge', 'title' => 'Reports & Dashboards', 'text' => 'Clear dashboards that show what is working and where deals are won or lost.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'A CRM your team will actually use, in four steps',
                        'items' => [
                            ['icon' => 'search', 'title' => '1. Review how you sell', 'text' => 'We look at how leads arrive, how you follow up and where deals currently slip through the cracks.'],
                            ['icon' => 'layout', 'title' => '2. Choose & shape the CRM', 'text' => 'We set up a new CRM or tune your existing one around your real pipeline, stages and fields.'],
                            ['icon' => 'share', 'title' => '3. Connect & automate', 'text' => 'We pipe in website enquiries, connect your email, calendar and messaging, and automate the follow-ups.'],
                            ['icon' => 'rocket', 'title' => '4. Train & refine', 'text' => 'We train your team, set up dashboards, then adjust as you use it so it keeps earning its keep.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why a CRM',
                        'heading' => 'Turn scattered leads into steady sales',
                        'width' => 'normal',
                        'body' => '<p>When enquiries live in an inbox, a notebook and three different apps, good leads go cold simply because nobody followed up in time. A properly set-up CRM gives you one reliable place for every contact, deal and conversation, with reminders and automations that make sure each opportunity is chased while it is still warm — so your sales become predictable instead of accidental.</p>'
                            .'<p>A CRM delivers the most when the rest of your stack feeds into it, so we commonly connect it with <a href="/whatsapp-omnichannel">WhatsApp and omnichannel messaging</a>, layer on <a href="/business-automation">follow-up automation</a>, and wire up your other tools through <a href="/api-integration">API integration</a>. <a href="/contact">Tell us how you handle leads today</a> and we will design a setup that closes the gaps.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'CRM FAQ',
                        'heading' => 'Common questions about CRM',
                        'items' => [
                            ['question' => 'What is a CRM and do I need one?', 'answer' => 'A CRM keeps every lead, customer and conversation in one place. If leads slip through the cracks or follow-ups get missed, you need one.'],
                            ['question' => 'Do you set up a new CRM or use my existing one?', 'answer' => 'Either. We can set up a new CRM or customise and improve the one you already have.'],
                            ['question' => 'Can leads from my website go into the CRM automatically?', 'answer' => 'Yes. We connect your website forms so every enquiry lands in your CRM instantly, with no manual entry.'],
                            ['question' => 'Can you automate follow-ups?', 'answer' => 'Yes. We set up automated reminders, emails and sequences so no lead is forgotten.'],
                            ['question' => 'Will I see my sales pipeline clearly?', 'answer' => 'Yes. We set up pipeline and deal views so you can see every opportunity and its stage at a glance.'],
                            ['question' => 'Which CRMs do you work with?', 'answer' => 'We work with popular CRMs and can recommend the best fit for your size, workflow and budget.'],
                            ['question' => 'Can you connect the CRM to my other tools?', 'answer' => 'Yes — email, calendar, WhatsApp, invoicing and more, so everything stays in sync.'],
                            ['question' => 'Will my team find it easy to use?', 'answer' => 'We keep it simple and can train your team so the CRM actually gets used day to day.'],
                            ['question' => 'How much does CRM work cost?', 'answer' => 'It depends on the setup, customisation and integrations needed. We scope it and agree a fixed price first.'],
                            ['question' => 'How do I get started?', 'answer' => 'Tell us how you handle leads today and where things fall through. We will design a CRM setup that fixes it.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- WHATSAPP & OMNICHANNEL
            [
                'title' => 'WhatsApp & Omnichannel Messaging',
                'slug' => 'whatsapp-omnichannel',
                'excerpt' => 'Reach customers on WhatsApp and every channel from one inbox — automated replies, broadcasts and support that convert.',
                'seo' => [
                    'title' => 'WhatsApp & Omnichannel Messaging Solutions',
                    'description' => 'Connect WhatsApp, chat, email and social messaging in one inbox with automation, broadcasts and chatbots — so you reply faster and convert more enquiries.',
                    'focus_keyword' => 'WhatsApp business and omnichannel messaging',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Omnichannel Messaging',
                        'heading' => 'Meet customers where they already chat',
                        'width' => 'normal',
                        'body' => '<p>Your customers message on WhatsApp, social media, website chat and email — and expect fast replies on all of them. We bring every channel into one shared inbox, add automated replies and chatbots for the common questions, and let your whole team respond without juggling apps.</p>'
                            .'<p>From the official WhatsApp Business API to broadcasts, campaigns and CRM integration, we set up messaging that actually converts enquiries into customers. <a href="/contact">Tell us which channels your customers use</a> and we will propose a setup.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What You Get',
                        'heading' => 'Faster replies, more conversions',
                        'items' => [
                            ['icon' => 'phone', 'title' => 'WhatsApp Business API', 'text' => 'Official WhatsApp setup for automated replies, broadcasts and shared team access.'],
                            ['icon' => 'layout', 'title' => 'One Shared Inbox', 'text' => 'WhatsApp, chat, email and social messages managed together in one place.'],
                            ['icon' => 'bolt', 'title' => 'Automated Replies & Chatbots', 'text' => 'Instant answers to common questions, with handover to a human when needed.'],
                            ['icon' => 'trending', 'title' => 'Broadcasts & Campaigns', 'text' => 'Reach opted-in customers with approved broadcast messages and offers.'],
                            ['icon' => 'share', 'title' => 'Truly Omnichannel', 'text' => 'Chat, email and social messaging unified so no enquiry is ever missed.'],
                            ['icon' => 'target', 'title' => 'CRM & Order Integration', 'text' => 'Link conversations to your CRM and orders for full customer context.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'One inbox for every channel, in four steps',
                        'items' => [
                            ['icon' => 'search', 'title' => '1. Map your channels', 'text' => 'We find where your customers actually message you — WhatsApp, chat, email and social — and what they ask.'],
                            ['icon' => 'phone', 'title' => '2. Set up WhatsApp & inbox', 'text' => 'We set up the official WhatsApp Business API and bring every channel into one shared team inbox.'],
                            ['icon' => 'bolt', 'title' => '3. Add automations', 'text' => 'We add automated replies, chatbots and broadcasts for the common questions and campaigns.'],
                            ['icon' => 'rocket', 'title' => '4. Launch & optimise', 'text' => 'We go live, connect your CRM and orders, then refine replies to convert more conversations.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why Omnichannel',
                        'heading' => 'Reply faster, win more customers',
                        'width' => 'normal',
                        'body' => '<p>WhatsApp is how billions of people now prefer to talk to businesses — and customers who message expect a reply in minutes, not the next working day. Scattering those conversations across personal phones, separate apps and inboxes means missed messages and lost sales. Bringing WhatsApp, website chat, email and social into one shared inbox lets your whole team reply quickly, consistently and without anything falling through the cracks.</p>'
                            .'<p>Messaging converts best when it is more than a chat window, so we connect it to <a href="/ai-agents-chatbots">AI chatbots</a> that answer instantly, log every conversation in your <a href="/crm-development">CRM</a>, and trigger <a href="/business-automation">automated follow-ups</a> after the chat. <a href="/contact">Tell us which channels your customers use</a> and we will propose a setup.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Messaging FAQ',
                        'heading' => 'Common questions about WhatsApp & omnichannel',
                        'items' => [
                            ['question' => 'What is omnichannel messaging?', 'answer' => 'Managing WhatsApp, website chat, email and social messages from one shared inbox, so nothing gets missed and replies stay fast.'],
                            ['question' => 'Can I use the official WhatsApp Business API?', 'answer' => 'Yes. We help you set up the WhatsApp Business API for automated replies, broadcasts and shared team access.'],
                            ['question' => 'Can I send broadcasts or campaigns?', 'answer' => 'Yes — you can send approved broadcast messages and campaigns to customers who have opted in to hear from you.'],
                            ['question' => 'Can replies be automated?', 'answer' => 'Yes. We set up automated replies and chatbots for common questions, with handover to a human when needed.'],
                            ['question' => 'Will all channels be in one place?', 'answer' => 'Yes. WhatsApp, chat, email and social messaging can land in one shared inbox for your whole team.'],
                            ['question' => 'Can it connect to my CRM or store?', 'answer' => 'Yes. We can link messaging to your CRM and orders so you have full context on every conversation.'],
                            ['question' => 'Is it compliant?', 'answer' => 'We follow the messaging platform rules, including opt-in requirements for WhatsApp, so your account stays in good standing.'],
                            ['question' => 'Can multiple team members reply?', 'answer' => 'Yes. Your team can share one number and inbox, with conversations assigned so nothing is missed.'],
                            ['question' => 'How much does it cost?', 'answer' => 'It depends on the channels, message volume and automation you need. We agree a clear price after scoping your setup.'],
                            ['question' => 'How do I get started?', 'answer' => 'Tell us which channels your customers use and what you want to automate, and we will propose a setup and price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- CUSTOM WEB APPLICATIONS
            [
                'title' => 'Custom Web Applications & SaaS',
                'slug' => 'custom-web-applications',
                'excerpt' => 'Bespoke web apps, customer portals and SaaS products built around your exact workflow — secure, scalable and fully yours.',
                'seo' => [
                    'title' => 'Custom Web Application & SaaS Development',
                    'description' => 'Bespoke web applications, customer portals, dashboards and SaaS products built around your workflow — secure, fast, scalable and fully owned by you.',
                    'focus_keyword' => 'custom web application development',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Custom Web Apps & SaaS',
                        'heading' => 'Software built around how you actually work',
                        'width' => 'normal',
                        'body' => '<p>When spreadsheets and off-the-shelf tools stop keeping up, a custom web application takes over — built around your exact workflow instead of forcing you to work around someone else\'s. Portals, dashboards, internal tools or a full SaaS product: we design and build it to fit.</p>'
                            .'<p>Everything is built on secure, modern foundations that scale as you grow, and you own the code outright. <a href="/contact">Share the problem you want to solve</a> and we will map the features, propose a plan and give you a fixed quote for the first phase.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Build',
                        'heading' => 'Web software tailored to your business',
                        'items' => [
                            ['icon' => 'code', 'title' => 'Bespoke Web Apps', 'text' => 'Software built for your exact workflow, not a template you have to fight.'],
                            ['icon' => 'users', 'title' => 'Customer & Client Portals', 'text' => 'Secure logins where customers or clients can see information and take action.'],
                            ['icon' => 'gauge', 'title' => 'Dashboards & Admin Panels', 'text' => 'Clear internal tools to manage your data, orders and day-to-day operations.'],
                            ['icon' => 'trending', 'title' => 'SaaS Products', 'text' => 'Subscription products with accounts, billing and dashboards, built to scale.'],
                            ['icon' => 'shield', 'title' => 'Secure & Scalable', 'text' => 'Modern foundations with security and growth built in from day one.'],
                            ['icon' => 'star', 'title' => 'You Own the Code', 'text' => 'The application and its code are yours to keep and host anywhere.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'From idea to working software, in four steps',
                        'items' => [
                            ['icon' => 'search', 'title' => '1. Discovery & scope', 'text' => 'We dig into the problem, your workflow and your users, then define exactly what the first version must do.'],
                            ['icon' => 'layout', 'title' => '2. Design & plan', 'text' => 'We design the screens and data, map the features into phases and give you a fixed quote for phase one.'],
                            ['icon' => 'code', 'title' => '3. Build in phases', 'text' => 'We build on secure, modern foundations and ship in stages so you see and use working software early.'],
                            ['icon' => 'rocket', 'title' => '4. Launch & support', 'text' => 'We launch, hand over code you fully own, and support and extend the app as your needs grow.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why Build Custom',
                        'heading' => 'Software that fits you — not the other way around',
                        'width' => 'normal',
                        'body' => '<p>Off-the-shelf tools are brilliant until your business outgrows them. Then you start paying per-seat fees for features you never use, bending your process to fit someone else\'s software, and stitching gaps together with spreadsheets. A custom web application flips that around: it is built for exactly how you work, removes the manual workarounds, and becomes an asset you own outright instead of a subscription you rent forever.</p>'
                            .'<p>Custom software is at its best when it is connected, so we build in <a href="/api-integration">API integration</a> with the tools you already rely on, add <a href="/business-automation">automation</a> for the repetitive steps, and can link it to your <a href="/crm-development">CRM</a>. <a href="/contact">Share the problem you want to solve</a> and we will map the features, propose a plan and quote the first phase.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Web Apps FAQ',
                        'heading' => 'Common questions about custom web apps',
                        'items' => [
                            ['question' => 'What is a custom web application?', 'answer' => 'Software built specifically for your workflow — like a portal, dashboard or tool — rather than an off-the-shelf product you have to work around.'],
                            ['question' => 'Can you build a customer or client portal?', 'answer' => 'Yes. We build secure portals where your customers or clients can log in, see information and take action.'],
                            ['question' => 'Can you build a SaaS product?', 'answer' => 'Yes. We can design and build a subscription-based web product, including accounts, billing and dashboards.'],
                            ['question' => 'Will it be secure?', 'answer' => 'Yes. We follow security best practices for authentication, data protection and safe handling of sensitive information.'],
                            ['question' => 'Can it scale as we grow?', 'answer' => 'Yes. We build on solid, modern foundations so your app can handle more users and features over time.'],
                            ['question' => 'Will I own the code?', 'answer' => 'Completely. You own the application and its code, and can host it wherever you like.'],
                            ['question' => 'Can you integrate it with other tools?', 'answer' => 'Yes — payments, CRMs, email and other APIs can all be connected.'],
                            ['question' => 'How much does a custom app cost?', 'answer' => 'Custom apps are quoted individually based on scope. We agree a clear plan and price before building.'],
                            ['question' => 'How long does it take?', 'answer' => 'It depends on complexity. We break it into phases so you see working software early and often.'],
                            ['question' => 'How do I get started?', 'answer' => 'Share the problem you want to solve. We will map the features, propose a plan and give you a fixed quote for the first phase.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- API & SYSTEMS INTEGRATION
            [
                'title' => 'API & Systems Integration',
                'slug' => 'api-integration',
                'excerpt' => 'Connect your website, apps and tools so data flows automatically — no more copy-paste between systems.',
                'seo' => [
                    'title' => 'API & Systems Integration Services',
                    'description' => 'Connect your website, CRM, payment, shipping and other tools with reliable API integrations so data syncs automatically and your systems work as one.',
                    'focus_keyword' => 'API integration services',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'API & Integration',
                        'heading' => 'Make your tools talk to each other',
                        'width' => 'normal',
                        'body' => '<p>When your website, CRM, payment, shipping and accounting tools do not talk to each other, your team becomes the glue — copying data by hand, making mistakes and wasting hours. API integration connects your systems so information flows between them automatically and everything stays in sync.</p>'
                            .'<p>We connect the tools you already use, migrate data safely when you switch, and build in monitoring so integrations keep running as your software updates. <a href="/contact">Tell us which tools you want connected</a> and we will propose the integration and a price.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Connect',
                        'heading' => 'Your systems, working as one',
                        'items' => [
                            ['icon' => 'share', 'title' => 'API Integrations', 'text' => 'Connect your website, apps and tools so they work together as one system.'],
                            ['icon' => 'trending', 'title' => 'Payment & Shipping', 'text' => 'Wire up payment gateways, shipping and tax so orders flow end to end.'],
                            ['icon' => 'target', 'title' => 'CRM & Marketing Sync', 'text' => 'Keep contacts and activity in sync across your CRM and marketing tools.'],
                            ['icon' => 'layout', 'title' => 'Data Migration & Sync', 'text' => 'Safely move and map data when you switch or combine systems.'],
                            ['icon' => 'bolt', 'title' => 'Webhooks & Automation', 'text' => 'Trigger actions automatically the moment something happens in a tool.'],
                            ['icon' => 'shield', 'title' => 'Reliable & Monitored', 'text' => 'Error handling, retries and alerts so integrations keep running smoothly.'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'How It Works',
                        'heading' => 'Connected systems, in four steps',
                        'items' => [
                            ['icon' => 'search', 'title' => '1. Map your systems', 'text' => 'We list the tools you use and the data that should flow between them, and where it breaks today.'],
                            ['icon' => 'target', 'title' => '2. Plan the integration', 'text' => 'We design how each system connects, what syncs and how often, and agree a fixed price up front.'],
                            ['icon' => 'code', 'title' => '3. Build & connect', 'text' => 'We build the integration, migrate data safely where needed and test it thoroughly on real records.'],
                            ['icon' => 'shield', 'title' => '4. Monitor & maintain', 'text' => 'We add error handling, retries and alerts, and keep integrations running as your software updates.'],
                        ],
                    ]],
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Why Integrate',
                        'heading' => 'Stop being the glue between your apps',
                        'width' => 'normal',
                        'body' => '<p>Every tool you add solves one problem and quietly creates another: another place data lives, another login, another export to copy somewhere else. When your website, CRM, payments, shipping and accounting do not talk to each other, your team becomes the integration — re-typing the same information, making avoidable mistakes and losing hours a week. API integration connects those systems so data moves between them automatically and everything stays in sync.</p>'
                            .'<p>Integration is the backbone of a business that runs smoothly, so it pairs naturally with <a href="/business-automation">workflow automation</a>, a connected <a href="/crm-development">CRM</a> and, when off-the-shelf tools fall short, a <a href="/custom-web-applications">custom web application</a> to tie it all together. <a href="/contact">Tell us which tools you want connected</a> and we will propose the integration and a price.</p>',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Integration FAQ',
                        'heading' => 'Common questions about API integration',
                        'items' => [
                            ['question' => 'What is an API integration?', 'answer' => 'Connecting two or more systems so they share data automatically — for example, sending website orders straight to your shipping and accounting tools.'],
                            ['question' => 'What can you integrate?', 'answer' => 'Payments, shipping, CRMs, email marketing, accounting, inventory and most tools that offer an API.'],
                            ['question' => 'Will data sync automatically?', 'answer' => 'Yes. Once connected, data flows between your systems automatically, so you stop copying and pasting.'],
                            ['question' => 'Can you connect older or custom systems?', 'answer' => 'Often yes. If a system has an API or an export, we can usually integrate it; we confirm after a quick review.'],
                            ['question' => 'What if an integration fails?', 'answer' => 'We build in error handling, retries and alerts so issues are caught and you are notified, not left with silent data loss.'],
                            ['question' => 'Can you migrate data between systems?', 'answer' => 'Yes. We can safely move and map data when you switch or combine tools.'],
                            ['question' => 'Is my data safe during integration?', 'answer' => 'Yes. We use secure connections and transfer only the data required for the integration.'],
                            ['question' => 'How much do integrations cost?', 'answer' => 'It depends on the systems and complexity involved. We scope each integration and agree a fixed price first.'],
                            ['question' => 'Do you maintain integrations after launch?', 'answer' => 'Yes. We can monitor and maintain your integrations so they keep working as your tools update.'],
                            ['question' => 'How do I get started?', 'answer' => 'Tell us which tools you want connected and what should happen between them. We will propose the integration and a price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- PORTFOLIO / OUR WORK
            [
                'title' => 'Our Work',
                'slug' => 'portfolio',
                'excerpt' => 'The range of websites we design and build — and exactly what goes into every project.',
                'seo' => [
                    'title' => 'Our Work — Website Design Portfolio & Examples',
                    'description' => 'See the kind of websites we design and build — business sites, online stores, redesigns, booking and landing pages — and what goes into every project. Fixed pricing, full ownership.',
                    'focus_keyword' => 'web design portfolio',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Our Work',
                        'heading' => 'Custom websites, built around real business goals',
                        'width' => 'normal',
                        'body' => '<p>We don\'t do cookie-cutter. Every website we build is designed around a specific business, its customers and the action it needs visitors to take — whether that\'s a booking, an order or an enquiry. Below is the range of work we take on and exactly what goes into each build.</p>'
                            .'<p>We\'re growing this showcase as we go, and we\'re always happy to walk you through examples relevant to your industry — just <a href="/contact">ask us</a>. Prefer to talk specifics? <a href="/services">Explore our services</a>, <a href="/pricing">compare packages</a>, or see the <a href="/industries">industries we work with</a>.</p>',
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'What We Build',
                        'heading' => 'The kind of websites we design and build',
                        'items' => [
                            ['icon' => 'brush', 'title' => 'Business & Brochure Sites', 'text' => 'Professional multi-page sites that present your services clearly and win trust.', 'href' => '/website-design'],
                            ['icon' => 'trending', 'title' => 'Online Stores', 'text' => 'E-commerce sites with clear product pages, secure checkout and easy management.', 'href' => '/ecommerce-website-development'],
                            ['icon' => 'phone', 'title' => 'Booking & Service Sites', 'text' => 'Lead- and booking-focused sites for clinics, trades and local service businesses.', 'href' => '/industries'],
                            ['icon' => 'layout', 'title' => 'Website Redesigns', 'text' => 'Modern rebuilds of dated or slow sites that keep your existing SEO intact.', 'href' => '/website-redesign'],
                            ['icon' => 'target', 'title' => 'Landing Pages & Microsites', 'text' => 'Focused, high-converting pages for a campaign, product or single offer.', 'href' => '/services'],
                            ['icon' => 'search', 'title' => 'Blogs & Content Hubs', 'text' => 'Content-rich sites built to publish regularly and grow organic search traffic.', 'href' => '/seo-services'],
                        ],
                    ]],
                    ['type' => 'features', 'data' => [
                        'eyebrow' => 'Built In, Every Time',
                        'heading' => 'What every project includes as standard',
                        'items' => [
                            ['icon' => 'mobile', 'title' => 'Mobile-First & Responsive', 'text' => 'Tested across phones, tablets and desktops so it looks right everywhere.'],
                            ['icon' => 'gauge', 'title' => 'Fast Performance', 'text' => 'Optimised images and lean code with Core Web Vitals in mind.'],
                            ['icon' => 'search', 'title' => 'SEO Foundations', 'text' => 'Clean structure, titles, meta, schema and a sitemap so Google understands your site.'],
                            ['icon' => 'check', 'title' => 'Accessible & Readable', 'text' => 'Considered contrast, clear type and sensible structure for every visitor.'],
                            ['icon' => 'shield', 'title' => 'Secure & Reliable', 'text' => 'Built on solid, standards-based code with security basics handled.'],
                            ['icon' => 'star', 'title' => 'Yours to Own', 'text' => 'You keep the website, code and content outright — no monthly lock-in.'],
                        ],
                    ]],
                    ['type' => 'testimonials', 'data' => [
                        'eyebrow' => 'Client Stories',
                        'heading' => 'What our clients say',
                        'items' => [],
                    ]],
                    ['type' => 'pricing', 'data' => [
                        'eyebrow' => 'Packages',
                        'heading' => 'Start your project at a clear fixed price',
                    ]],
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Our Work FAQ',
                        'heading' => 'Common questions about our work',
                        'items' => [
                            ['question' => 'Can I see examples of your work?', 'answer' => 'We are growing this showcase, and we are always happy to walk you through examples relevant to your industry on request. Just ask us and we will share the most useful ones for your project.'],
                            ['question' => 'Why do you not show lots of client logos and case studies?', 'answer' => 'We respect our clients\' privacy and only feature work with permission, so we would rather share relevant examples directly with you than publish everything publicly. Ask us and we will show you work close to what you need.'],
                            ['question' => 'What types of websites do you build?', 'answer' => 'Business and brochure sites, online stores, booking and service sites, redesigns, landing pages and microsites, and content-rich blogs. If you are unsure which fits, tell us your goals and we will advise.'],
                            ['question' => 'Do you build custom designs or use templates?', 'answer' => 'We design around your brand, content and goals rather than dropping you into a rigid template, so your site reflects your business and has room to grow.'],
                            ['question' => 'What is included in every project?', 'answer' => 'Every build is mobile-first and responsive, fast and accessible, with SEO foundations, solid security basics, and full ownership handed to you — no monthly lock-in.'],
                            ['question' => 'Can you build something similar to a site I like?', 'answer' => 'Yes. Share a few sites you admire and we will use them as inspiration to design something original that fits your brand — we do not copy, we create for you.'],
                            ['question' => 'Will my website be mobile-friendly?', 'answer' => 'Always. Every site is mobile-first and tested across phones, tablets and desktops, with fast load times and readable, accessible layouts.'],
                            ['question' => 'Do you build e-commerce stores?', 'answer' => 'Yes. We build online stores with clear product pages, secure checkout and an easy dashboard. See our dedicated e-commerce development service for more.'],
                            ['question' => 'How much does a project cost?', 'answer' => 'Our fixed packages start at $199, with Business and Premium options for larger sites, and custom quotes for e-commerce and advanced features. Compare them on our pricing page.'],
                            ['question' => 'How do I start my project?', 'answer' => 'Share your requirements through our short project form. We reply quickly with a free quote and a 15-minute review call to confirm scope, timeline and a fixed price.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- PRICING (dedicated template)
            [
                'title' => 'Pricing',
                'slug' => 'pricing',
                'excerpt' => 'Transparent, affordable website packages from $199. Compare Starter, Business, Premium and Custom plans.',
                'seo' => [
                    'title' => 'Website Pricing & Packages from $199',
                    'description' => 'Affordable, transparent website packages starting at $199 one-time. Compare Starter, Business, Premium and Custom plans — fixed pricing, no monthly lock-in, full ownership.',
                    'focus_keyword' => 'website design packages pricing',
                ],
                'sections' => [
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Pricing FAQ',
                        'heading' => 'Common questions about pricing',
                        'items' => [
                            ['question' => 'How much does a website cost?', 'answer' => 'Our fixed packages are $199 for Starter (5 pages), $299 for Business (10 pages) and $599 for Premium (20 pages). E-commerce and advanced projects are quoted individually. All prices are one-time, in USD.'],
                            ['question' => 'Are your prices one-time or monthly?', 'answer' => 'One-time. You pay a single fixed price for your website with no monthly lock-in and no recurring fees to keep it online. Optional ongoing support is separate and entirely up to you.'],
                            ['question' => 'What is included in each package?', 'answer' => 'Each package includes a set number of pages, responsive mobile-first design, on-page SEO basics, contact and inquiry forms, revision rounds, and a support period on Business and Premium. The comparison table shows the details side by side.'],
                            ['question' => 'What is the difference between the packages?', 'answer' => 'Mainly the number of pages, the amount of included revisions and the length of free support. Starter suits a simple presence, Business a growing company, and Premium a larger, content-rich site with a blog.'],
                            ['question' => 'Which package should I choose?', 'answer' => 'Choose Starter for a straightforward professional site, Business for more pages and support, Premium for a content-rich site with a blog, or request a Custom quote for e-commerce and advanced features. Tell us your goals and we will recommend honestly.'],
                            ['question' => 'Are there any hidden fees?', 'answer' => 'No. We agree a fixed price in writing before any work begins, and that is what you pay. There are no surprise invoices or add-ons sneaked in later.'],
                            ['question' => 'What about hosting and domain costs?', 'answer' => 'Hosting and your domain name are paid directly to your chosen provider, so they stay in your own name with no markup from us. We guide you in choosing a reliable host and connecting your domain at no extra charge.'],
                            ['question' => 'Do you offer custom quotes?', 'answer' => 'Yes. E-commerce stores and projects with advanced features are quoted individually so we can scope them properly. Share your requirements and we will prepare a tailored fixed price.'],
                            ['question' => 'How do payments work?', 'answer' => 'Prices are one-time and in USD. Payment terms are agreed on your free review call before the project starts, so everything is clear up front.'],
                            ['question' => 'What if I need more pages or features later?', 'answer' => 'No problem. Your site is built to grow — you can add pages or features later and we will quote any extra work fairly when you need it.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- BLOG (dedicated template)
            [
                'title' => 'Blog',
                'slug' => 'blog',
                'excerpt' => 'Practical, jargon-free articles on web design, SEO and growing your business online.',
                'seo' => [
                    'title' => 'Blog — Web Design & Online Growth Tips',
                    'description' => 'Practical, honest articles on web design, website pricing, on-page SEO and converting visitors — written to help small businesses grow online.',
                    'focus_keyword' => 'web design blog',
                ],
                'sections' => [],
            ],

            // ---------------------------------------------------------------- CONTACT (dedicated template)
            [
                'title' => 'Contact Us',
                'slug' => 'contact',
                'excerpt' => 'Tell us about your project and get a free quote plus a 15-minute review meeting.',
                'seo' => [
                    'title' => 'Contact Us — Get Your Website Quote',
                    'description' => 'Get an affordable professional website. Share your project requirements and we\'ll reply quickly with a free quote and a 15-minute review meeting.',
                    'focus_keyword' => 'get a website quote',
                ],
                'sections' => [
                    ['type' => 'faq', 'data' => [
                        'eyebrow' => 'Contact FAQ',
                        'heading' => 'Common questions before you get in touch',
                        'items' => [
                            ['question' => 'How do I get a quote?', 'answer' => 'Fill in the project form on this page with a few details about your business and goals. We reply quickly with a free quote and a 15-minute review call — no obligation.'],
                            ['question' => 'How quickly will you respond?', 'answer' => 'Fast — usually within one business day. We know you want to get moving, so we aim to reply to every enquiry promptly with clear next steps.'],
                            ['question' => 'Is the consultation really free?', 'answer' => 'Yes. The 15-minute review call is completely free and carries no obligation. It is simply a chance to confirm scope, answer your questions and agree a fixed price if you wish to proceed.'],
                            ['question' => 'What information should I include?', 'answer' => 'Tell us about your business and goals, the package or number of pages you have in mind, and any examples of sites you like. The more context you share, the more accurate your quote will be.'],
                            ['question' => 'Can I attach a file with my requirements?', 'answer' => 'Yes. You can upload a brief, mockup, logo or requirements document — PDF, Word, Excel, text or image — up to 10 MB, directly on the inquiry form.'],
                            ['question' => 'Do I have to choose a package first?', 'answer' => 'No. A general enquiry is absolutely fine. Describe what you need and we will recommend the most suitable package honestly, including when you need less than you think.'],
                            ['question' => 'How else can I contact you?', 'answer' => 'As well as the form, you can reach us by email or phone, and chat with us on Telegram. Use whichever is most convenient for you.'],
                            ['question' => 'Will my details be kept private?', 'answer' => 'Yes. Your details are kept confidential, used only to respond to your enquiry, and never sold. See our privacy policy for how we handle your information.'],
                            ['question' => 'Which countries do you work with?', 'answer' => 'Every country. We are a remote-first studio working with businesses worldwide. All communication is online and prices are shown in USD, so your location is never a barrier.'],
                            ['question' => 'What happens after I submit the form?', 'answer' => 'We review your requirements, schedule a free 15-minute review call, then send a tailored proposal with a fixed price. Once you are happy, we design and launch your site.'],
                        ],
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- PRIVACY
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy',
                'excerpt' => 'How we collect, use and protect your personal information.',
                'seo' => [
                    'title' => 'Privacy Policy',
                    'description' => 'How we collect, use, store and protect the personal information you share with us, and the choices you have over your data.',
                    'robots' => 'index, follow',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Legal',
                        'heading' => 'Privacy Policy',
                        'width' => 'narrow',
                        'body' => '<p><em>Last updated: '.now()->format('F Y').'. This is a general template. Please review it with a qualified professional and tailor it to your business and jurisdiction before publishing.</em></p>'
                            .'<p>This Privacy Policy explains how we collect, use and protect the information you provide when you visit our website or request a quote. By using this website you agree to the practices described here.</p>'
                            .'<h3>Information we collect</h3>'
                            .'<ul><li><strong>Information you give us</strong> — such as your name, email address, phone number and project details when you submit an inquiry or contact form.</li>'
                            .'<li><strong>Usage information</strong> — such as pages visited, approximate location and device/browser type, collected through cookies and analytics to help us improve the site.</li></ul>'
                            .'<h3>How we use your information</h3>'
                            .'<ul><li>To respond to your inquiry and prepare a quote or proposal.</li>'
                            .'<li>To deliver and support the services you request.</li>'
                            .'<li>To improve our website, content and user experience.</li>'
                            .'<li>To send service-related communications. We do not sell your personal data.</li></ul>'
                            .'<h3>Cookies</h3>'
                            .'<p>We use essential cookies to make the site work and, where enabled, analytics cookies to understand how visitors use the site. You can control cookies through your browser settings.</p>'
                            .'<h3>Data retention and security</h3>'
                            .'<p>We keep personal information only as long as needed for the purposes above or as required by law, and we apply reasonable technical and organisational measures to protect it.</p>'
                            .'<h3>Your rights</h3>'
                            .'<p>Depending on where you live, you may have the right to access, correct or delete your personal data, or object to certain processing. To exercise these rights, <a href="/contact">contact us</a>.</p>'
                            .'<h3>Contact</h3>'
                            .'<p>Questions about this policy? Please <a href="/contact">get in touch</a> and we\'ll be happy to help.</p>',
                    ]],
                ],
            ],

            // ---------------------------------------------------------------- TERMS
            [
                'title' => 'Terms of Service',
                'slug' => 'terms',
                'excerpt' => 'The terms that govern the use of our website and services.',
                'seo' => [
                    'title' => 'Terms of Service',
                    'description' => 'The terms and conditions that govern your use of our website and the design and development services we provide.',
                    'robots' => 'index, follow',
                ],
                'sections' => [
                    ['type' => 'richtext', 'data' => [
                        'eyebrow' => 'Legal',
                        'heading' => 'Terms of Service',
                        'width' => 'narrow',
                        'body' => '<p><em>Last updated: '.now()->format('F Y').'. This is a general template. Please review it with a qualified professional and tailor it to your business before publishing.</em></p>'
                            .'<p>These Terms of Service govern your use of this website and the services we provide. By engaging our services or using this website, you agree to these terms.</p>'
                            .'<h3>Our services</h3>'
                            .'<p>We provide website design and development services as described in the package or proposal agreed with you. The specific scope, deliverables, timeline and price for your project are confirmed in writing before work begins.</p>'
                            .'<h3>Quotes and payments</h3>'
                            .'<ul><li>Prices are quoted in USD and are one-time unless stated otherwise.</li>'
                            .'<li>Payment terms are agreed before the project starts.</li>'
                            .'<li>Prices shown on this website are indicative and may change for custom scopes.</li></ul>'
                            .'<h3>Client responsibilities</h3>'
                            .'<p>You agree to provide the content, materials and feedback needed to complete your project in a timely manner, and confirm you have the right to use any materials you supply.</p>'
                            .'<h3>Revisions and delivery</h3>'
                            .'<p>Each package includes a defined number of revision rounds. Delivery timelines assume content and feedback are provided promptly. Additional work beyond the agreed scope may be quoted separately.</p>'
                            .'<h3>Ownership</h3>'
                            .'<p>On full payment, you own the final website and its content. Any third-party components remain subject to their own licences.</p>'
                            .'<h3>Limitation of liability</h3>'
                            .'<p>Our services are provided with reasonable care and skill. To the extent permitted by law, we are not liable for indirect or consequential losses arising from the use of your website.</p>'
                            .'<h3>Contact</h3>'
                            .'<p>Questions about these terms? Please <a href="/contact">contact us</a>.</p>',
                    ]],
                ],
            ],
        ];
    }
}
