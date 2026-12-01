<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Content;
use App\Core\View;
use App\Support\Schema;

final class SiteController
{
    public function home(): void
    {
        $pricing = Content::get('pricing');
        $faqs = array_values(array_filter(Content::get('faqs'), static fn($f) => $f['home']));

        View::render('pages/home', [
            'hero'         => Content::get('hero'),
            'facts'        => Content::get('facts'),
            'why'          => Content::get('why'),
            'intro'        => Content::get('features_intro'),
            'features'     => Content::get('features'),
            'how'          => Content::get('how'),
            'who'          => Content::get('who'),
            'pricing'      => $pricing,
            'cases'        => array_slice(Content::caseStudies(), 0, 3),
            'testimonials' => Content::get('testimonials'),
            'logos'        => Content::get('logos'),
            'posts'        => Content::latestPosts(3),
            'faqs'         => $faqs,
            'cta'          => Content::get('cta'),
            'bodyClass'    => 'page-home',
            'seo' => [
                'title' => setting('seo.title'),
                'description' => setting('seo.description'),
                'path' => '/',
                'jsonld' => [Schema::organization(), Schema::software($pricing['plans']), Schema::faq($faqs)],
            ],
        ]);
    }

    public function pricing(): void
    {
        $pricing = Content::get('pricing');
        $faqs = array_values(array_filter(Content::get('faqs'), static fn($f) => $f['pricing']));

        View::render('pages/pricing', [
            'pricing' => $pricing,
            'faqs' => $faqs,
            'seo' => [
                'title' => $pricing['page']['seo']['title'],
                'description' => $pricing['page']['seo']['description'],
                'path' => '/pricing',
                'jsonld' => [Schema::software($pricing['plans']), Schema::faq($faqs),
                    Schema::breadcrumbs([['Home', '/'], ['Pricing', '/pricing']])],
            ],
        ]);
    }

    public function features(): void
    {
        $page = Content::get('features_page');

        View::render('pages/features', [
            'page' => $page,
            'seo' => [
                'title' => $page['seo']['title'],
                'description' => $page['seo']['description'],
                'path' => '/features',
                'jsonld' => [Schema::breadcrumbs([['Home', '/'], ['Features', '/features']])],
            ],
        ]);
    }

    public function howToUse(): void
    {
        View::render('pages/how-to-use', [
            'how' => Content::get('how'),
            'tutorials' => Content::posts('tutorials'),
            'guides' => array_slice(Content::posts('guides'), 0, 2),
            'cta' => Content::get('cta'),
            'seo' => [
                'title' => 'How to use BRIX AI | ' . setting('site_name'),
                'description' => 'Install the app, make your offer and go live. How to set up bundles, packs and upsells with BRIX AI.',
                'path' => '/how-to-use',
                'jsonld' => [Schema::breadcrumbs([['Home', '/'], ['How to use', '/how-to-use']])],
            ],
        ]);
    }

    public function contact(): void
    {
        View::render('pages/contact', [
            'seo' => [
                'title' => 'Contact us | ' . setting('site_name'),
                'description' => 'Questions about BRIX AI, plans or your store setup? Send us a message.',
                'path' => '/contact',
            ],
        ]);
    }

    public function page(string $slug): void
    {
        $page = Content::page($slug);
        if (!$page) {
            $this->notFound();
            return;
        }
        View::render('pages/page', [
            'page' => $page,
            'slug' => $slug,
            'seo' => [
                'title' => $page['title'] . ' | ' . setting('site_name'),
                'description' => $page['lead'] ?: setting('seo.description'),
                'path' => '/' . $slug,
                'noindex' => trim(strip_tags($page['body'])) === '',
            ],
        ]);
    }

    public function notFound(): void
    {
        View::render('pages/404', [
            'seo' => ['title' => 'Page not found | ' . setting('site_name'), 'noindex' => true],
        ], 'layouts/site', 404);
    }
}
