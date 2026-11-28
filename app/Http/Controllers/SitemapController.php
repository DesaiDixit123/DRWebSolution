<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CompletedProject;
use App\Models\Services;
use App\Models\Subservice;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/about'), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('servicesFrontend.index'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('projects.index'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('insights.index'), 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/testimonials'), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
            ['loc' => route('hiring.index'), 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
            ['loc' => url('/contact'), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => now()->toAtomString()],
        ];

        foreach (Services::where('status', '1')->orderBy('order_index')->get() as $service) {
            if (!empty($service->slug)) {
                $urls[] = [
                    'loc' => route('servicesFront.show', $service->slug),
                    'priority' => '0.9',
                    'changefreq' => 'weekly',
                    'lastmod' => optional($service->updated_at)->toAtomString() ?: now()->toAtomString(),
                ];
            }
        }

        foreach (Subservice::where('status', '1')->orderBy('id')->get() as $sub) {
            if (!empty($sub->slug)) {
                $urls[] = [
                    'loc' => route('SubServicesFront.show', $sub->slug),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                    'lastmod' => optional($sub->updated_at)->toAtomString() ?: now()->toAtomString(),
                ];
            }
        }

        foreach (CompletedProject::orderBy('id')->get() as $proj) {
            if (!empty($proj->slug)) {
                $urls[] = [
                    'loc' => route('projects.show', $proj->slug),
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                    'lastmod' => optional($proj->updated_at)->toAtomString() ?: now()->toAtomString(),
                ];
            }
        }

        foreach (Blog::where('status', 1)->orderBy('created_at', 'desc')->get() as $blog) {
            if (!empty($blog->slug)) {
                $urls[] = [
                    'loc' => route('insights.show', $blog->slug),
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                    'lastmod' => optional($blog->updated_at)->toAtomString() ?: now()->toAtomString(),
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
            $xml .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
            $xml .= '    <changefreq>' . e($u['changefreq']) . "</changefreq>\n";
            $xml .= '    <priority>' . e($u['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
