<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Services;
use App\Models\Subservice;
use App\Models\CompletedProject;
use App\Models\Testimonial;

class DnrCodexRealDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Subservice::truncate();
        Services::truncate();
        CompletedProject::truncate();
        Testimonial::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Seed 9 Complete IT Company Services + 36 Sub-Services
        $servicesData = [
            [
                'service_name' => 'Web Development',
                'icon' => 'fas fa-laptop-code',
                'description' => 'Full-stack custom web applications, scalable SaaS platforms, corporate portals, and high-concurrency APIs engineered with Laravel, MERN Stack, React, Next.js, and Python Django.',
                'subservices' => [
                    ['Full-Stack MERN & React Applications', 'High-speed single-page and server-rendered web applications built with React.js, Next.js, Node.js, and MongoDB for modern businesses.'],
                    ['Laravel & PHP Enterprise Portals', 'Robust, secure business portals, booking platforms, and multi-role admin systems engineered on Laravel 12 and PHP 8.3+.'],
                    ['Python Django Web Systems', 'Data-driven web platforms, e-commerce engines, and automation backends built with Django and PostgreSQL.'],
                    ['REST & GraphQL API Architecture', 'Decoupled, well-documented API layers with OAuth2/JWT security, webhook orchestration, and third-party integrations.'],
                ],
            ],
            [
                'service_name' => 'Mobile App Development',
                'icon' => 'fas fa-mobile-alt',
                'description' => 'Cross-platform iOS and Android mobile applications built with Flutter and React Native — including multi-app User, Partner, and Driver ecosystems published on Google Play and the App Store.',
                'subservices' => [
                    ['Flutter Cross-Platform Apps', 'Single-codebase Android & iOS applications delivering native 60fps performance, real-time chat, and clean UI.'],
                    ['React Native Mobile Engineering', 'Scalable mobile apps sharing business logic with your React web platform for faster feature releases.'],
                    ['Multi-App Business Ecosystems', 'Connected User, Partner/Vendor, Agent, and Driver mobile apps synced in real time with a centralized admin dashboard.'],
                    ['Play Store & App Store Publishing', 'End-to-end app signing, store listing optimization, compliance checks, and zero-hassle production releases.'],
                ],
            ],
            [
                'service_name' => 'Digital Marketing & SEO',
                'icon' => 'fas fa-bullhorn',
                'description' => 'Data-driven digital growth strategies combining technical SEO, Google Ads (PPC), social media marketing, and conversion optimization to bring qualified leads and measurable ROI.',
                'subservices' => [
                    ['Technical & On-Page SEO', 'Core Web Vitals optimization, schema markup, XML sitemaps, keyword architecture, and Google Search Console ranking growth.'],
                    ['Google Ads & Performance PPC', 'High-ROI search, display, and remarketing campaigns engineered to lower cost-per-lead and scale revenue.'],
                    ['Social Media Marketing (Meta & LinkedIn)', 'Targeted brand awareness, lead-generation creatives, and audience funnels across Instagram, Facebook, and LinkedIn.'],
                    ['Local SEO & Content Growth', 'Google Business Profile optimization, local Ahmedabad/pan-India search visibility, and authority content marketing.'],
                ],
            ],
            [
                'service_name' => 'UI/UX & Product Design',
                'icon' => 'fas fa-pen-nib',
                'description' => 'Research-led user interfaces, interactive Figma prototypes, and scalable design systems crafted for web apps, SaaS dashboards, and mobile experiences.',
                'subservices' => [
                    ['Figma Wireframing & Prototyping', 'Interactive user flows and clickable product prototypes validated before a single line of code is written.'],
                    ['SaaS & Admin Dashboard Design', 'Information-dense enterprise dashboards structured for clarity, speed, and effortless daily team workflows.'],
                    ['Mobile App UI/UX Systems', 'Thumb-friendly iOS and Android interface designs following Human Interface and Material Design standards.'],
                    ['Design Systems & Brand Identity', 'Reusable component libraries, typography scales, and cohesive visual guidelines across all digital touchpoints.'],
                ],
            ],
            [
                'service_name' => 'Custom Software, CRM & ERP',
                'icon' => 'fas fa-cubes',
                'description' => 'Tailored business automation software including custom CRMs, ERP inventory systems, HRMS attendance platforms, and role-based management portals.',
                'subservices' => [
                    ['Custom CRM Platforms', 'Lead pipelines, automated follow-ups, quotation builders, and sales analytics tailored to your exact sales workflow.'],
                    ['ERP & Inventory Management', 'Multi-branch stock tracking, vendor billing, purchase orders, and automated financial reporting dashboards.'],
                    ['HRMS & Workforce Portals', 'Attendance tracking, geo-fenced check-ins, leave approvals, payroll automation, and employee self-service apps.'],
                    ['Custom CMS & Admin Panels', 'Intuitive content and operations dashboards giving your team complete control without developer bottlenecks.'],
                ],
            ],
            [
                'service_name' => 'E-Commerce & Marketplaces',
                'icon' => 'fas fa-shopping-cart',
                'description' => 'High-converting online stores and multi-vendor marketplaces with real-time inventory sync, Razorpay/Stripe payments, and automated order logistics.',
                'subservices' => [
                    ['Multi-Vendor Marketplaces', 'Vendor onboarding, commission splits, independent seller dashboards, and unified customer checkout flows.'],
                    ['Custom Online Storefronts', 'Lightning-fast custom e-commerce websites built with Laravel, Django, or headless React for maximum conversion.'],
                    ['Payment & Shipping Integrations', 'Seamless integration with Razorpay, Stripe, UPI, Shiprocket, Delhivery, and automated GST invoicing.'],
                    ['Catalog & Cart Optimization', 'Faceted search, wishlist sync, coupon engines, and abandoned-cart recovery to maximize order value.'],
                ],
            ],
            [
                'service_name' => 'Cloud & DevOps Engineering',
                'icon' => 'fas fa-cloud-upload-alt',
                'description' => 'Resilient cloud infrastructure on AWS, Docker containerization, automated CI/CD pipelines, Cloudflare security, and high-availability database scaling.',
                'subservices' => [
                    ['AWS & Cloud Architecture', 'Production-grade EC2, ECS, S3, RDS, and auto-scaling server setups optimized for cost and uptime.'],
                    ['Docker & CI/CD Automation', 'Containerized deployments with GitHub Actions pipelines for zero-downtime staging and production releases.'],
                    ['Cloudflare CDN & Security', 'Global edge caching, DDoS protection, WAF rules, and SSL hardening for sub-second worldwide load times.'],
                    ['Database Scaling & Backups', 'MySQL, PostgreSQL, MongoDB, and Redis tuning with automated encrypted daily backups and failover plans.'],
                ],
            ],
            [
                'service_name' => 'AI & Automation Solutions',
                'icon' => 'fas fa-robot',
                'description' => 'Practical AI integrations, intelligent customer support chatbots, WhatsApp business automation, and workflow orchestration to save hours of manual work.',
                'subservices' => [
                    ['AI Chatbots & Support Assistants', 'Context-aware conversational assistants trained on your business knowledge base for 24/7 lead capture.'],
                    ['WhatsApp & Lead Automation', 'Automated WhatsApp notifications, booking confirmations, and CRM lead routing triggered in real time.'],
                    ['Business Process Automation', 'Eliminating repetitive spreadsheet and data-entry tasks with custom APIs, webhooks, and scheduled jobs.'],
                    ['Smart Analytics & Reporting', 'Automated executive KPI summaries, forecasting dashboards, and real-time anomaly alerts.'],
                ],
            ],
            [
                'service_name' => 'IT Consulting & Maintenance',
                'icon' => 'fas fa-headset',
                'description' => 'Dedicated technical advisory, codebase audits, legacy modernization, security hardening, and 24/7 SLA maintenance to keep your systems running smoothly.',
                'subservices' => [
                    ['Architecture & Code Audits', 'Comprehensive review of performance bottlenecks, database queries, and security vulnerabilities with an action roadmap.'],
                    ['Legacy System Modernization', 'Smooth migration of outdated monolithic apps to modern Laravel, React, or cloud-native architectures.'],
                    ['24/7 SLA Monitoring & Support', 'Proactive uptime monitoring, dependency patching, server health checks, and rapid issue resolution.'],
                    ['QA & Automated Testing', 'End-to-end functional testing, cross-device verification, and load testing before every major release.'],
                ],
            ],
        ];

        $serviceIds = [];
        foreach ($servicesData as $idx => $sData) {
            $service = Services::create([
                'service_name' => $sData['service_name'],
                'slug' => Str::slug($sData['service_name']),
                'description' => $sData['description'],
                'icon' => $sData['icon'],
                'order_index' => $idx + 1,
                'status' => 1,
                'seo_title' => $sData['service_name'] . ' — DnrCodex IT Solutions',
                'seo_description' => $sData['description'],
            ]);
            $serviceIds[$sData['service_name']] = $service->id;

            foreach ($sData['subservices'] as $subIdx => $sub) {
                Subservice::create([
                    'service_id' => $service->id,
                    'subservice_name' => $sub[0],
                    'slug' => Str::slug($sub[0]),
                    'description' => $sub[1],
                    'order_index' => $subIdx + 1,
                    'status' => 1,
                    'seo_title' => $sub[0] . ' — DnrCodex',
                    'seo_description' => $sub[1],
                ]);
            }
        }

        // 2. Import ALL 18 Real Portfolio Projects from Dixit Portfolio JSON
        $jsonPath = base_path('../Server_Dixit_Portfolio/data/database.json');
        if (file_exists($jsonPath)) {
            $portfolioDb = json_decode(file_get_contents($jsonPath), true);

            $projects = $portfolioDb['projects'] ?? [];
            foreach ($projects as $pIdx => $proj) {
                $title = $proj['title'] ?? ('DnrCodex Project ' . ($pIdx + 1));
                $isMobile = !empty($proj['isMobileApp']);
                $lang = $proj['projectLanguage'] ?? 'Full Stack';
                $lowerTitle = strtolower($title);

                // Map to real DnrCodex service
                if ($isMobile) {
                    $mappedServiceId = $serviceIds['Mobile App Development'];
                } elseif (str_contains($lowerTitle, 'ecommerce') || str_contains($lowerTitle, 'shop')) {
                    $mappedServiceId = $serviceIds['E-Commerce & Marketplaces'];
                } elseif (str_contains($lowerTitle, 'hrms') || str_contains($lowerTitle, 'policy') || str_contains($lowerTitle, 'chemical')) {
                    $mappedServiceId = $serviceIds['Custom Software, CRM & ERP'];
                } else {
                    $mappedServiceId = $serviceIds['Web Development'];
                }

                // Build clean tech stack array
                $techs = [$lang];
                if ($isMobile) {
                    $techs[] = 'Android & iOS';
                    $techs[] = 'REST API';
                } elseif (stripos($lang, 'MERN') !== false) {
                    $techs = ['React.js', 'Node.js', 'Express', 'MongoDB'];
                } elseif (stripos($lang, 'Laravel') !== false) {
                    $techs = ['Laravel', 'PHP', 'MySQL', 'Tailwind CSS'];
                } elseif (stripos($lang, 'Django') !== false) {
                    $techs = ['Python', 'Django', 'PostgreSQL', 'HTML/CSS'];
                } elseif (stripos($lang, 'CodeIgniter') !== false) {
                    $techs = ['PHP', 'CodeIgniter', 'MySQL', 'Bootstrap'];
                } elseif (stripos($lang, 'React') !== false) {
                    $techs = ['React.js', 'Tailwind CSS', 'REST API'];
                }

                $primaryImage = $proj['image1'] ?? null;
                if (!$primaryImage && !empty($proj['apps'][0]['screenshots'][0])) {
                    $primaryImage = $proj['apps'][0]['screenshots'][0];
                }

                $slugBase = Str::slug($title);
                $slug = CompletedProject::where('slug', $slugBase)->exists()
                    ? $slugBase . '-' . ($pIdx + 1)
                    : $slugBase;

                CompletedProject::create([
                    'title' => $title,
                    'slug' => $slug,
                    'service_id' => $mappedServiceId,
                    'project_url' => !empty($proj['liveLink']) ? $proj['liveLink'] : null,
                    'github_url' => !empty($proj['githubLink']) ? $proj['githubLink'] : null,
                    'image' => $primaryImage,
                    'short_description' => $proj['shortDescription'] ?? '',
                    'description' => $proj['description'] ?? ($proj['shortDescription'] ?? ''),
                    'technologies' => array_values(array_unique($techs)),
                    'status' => 'completed',
                ]);
            }

            // 3. Import ALL 6 Real Client Testimonials
            $testimonials = $portfolioDb['testimonials'] ?? [];
            foreach ($testimonials as $tIdx => $t) {
                $reviewText = $t['content'] ?? '';
                $reviewText = str_replace(['Dixit Desai', 'Dixit'], ['DnrCodex', 'DnrCodex'], $reviewText);

                Testimonial::create([
                    'name' => $t['name'] ?? 'Client',
                    'designation' => $t['role'] ?? 'Founder',
                    'review' => $reviewText,
                    'rating' => (int) ($t['rating'] ?? 5),
                    'image' => $t['image'] ?? null,
                    'status' => 1,
                    'order_index' => $tIdx + 1,
                ]);
            }
        }
    }
}
