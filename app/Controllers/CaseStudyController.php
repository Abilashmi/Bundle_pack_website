<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Content;
use App\Core\View;
use App\Support\Schema;

final class CaseStudyController
{
    public function index(): void
    {
        $industry = isset($_GET['industry']) ? Content::slug((string) $_GET['industry']) : null;
        $industries = Content::industries();
        if ($industry && !isset($industries[$industry])) {
            $industry = null;
        }

        View::render('pages/case-studies', [
            'cases' => Content::caseStudies($industry),
            'industries' => $industries,
            'active' => $industry,
            'cta' => Content::get('cta'),
            'seo' => [
                'title' => 'Case studies | ' . setting('site_name'),
                'description' => 'How Shopify brands used BRIX to grow order value with cart upsells, Frequently Bought Together, complete-look recommendations and reward tiers.',
                'path' => '/case-studies',
                'jsonld' => [Schema::breadcrumbs([['Home', '/'], ['Case studies', '/case-studies']])],
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $cs = Content::caseStudy($slug);
        if (!$cs) {
            (new SiteController())->notFound();
            return;
        }
        $path = '/case-studies/' . $cs['slug'];
        $others = array_values(array_filter(Content::caseStudies(), static fn($c) => $c['slug'] !== $slug));

        View::render('pages/case-study', [
            'cs' => $cs,
            'others' => array_slice($others, 0, 2),
            'url' => abs_url($path),
            'bodyClass' => 'page-case',
            'seo' => [
                'title' => $cs['seo_title'],
                'description' => $cs['seo_description'],
                'path' => $path,
                'type' => 'article',
                'published' => $cs['published_at'],
                'jsonld' => [
                    Schema::article($cs + ['author' => ['name' => 'BRIX Team']], $path, 'Article'),
                    Schema::faq($cs['faqs']),
                    Schema::breadcrumbs([['Home', '/'], ['Case studies', '/case-studies'], [$cs['title'], $path]]),
                ],
            ],
        ]);
    }
}
