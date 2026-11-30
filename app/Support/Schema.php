<?php
declare(strict_types=1);

namespace App\Support;

/** JSON-LD structured data builders. Every value comes from real content. */
final class Schema
{
    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'BRIX',
            'url' => config('url'),
            'logo' => abs_url('/assets/img/brix-mark-dark.png'),
            'email' => setting('contact_email') ?: null,
            'sameAs' => array_values(array_filter((array) setting('social', []))),
        ];
    }

    public static function software(array $plans): array
    {
        $offers = [];
        foreach ($plans as $p) {
            $offers[] = [
                '@type' => 'Offer',
                'name' => $p['name'],
                'price' => (string) $p['month'],
                'priceCurrency' => 'USD',
                'description' => $p['range'],
            ];
        }
        return [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => setting('site_name'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Shopify',
            'description' => setting('seo.description'),
            'url' => config('url'),
            'offers' => $offers,
        ];
    }

    public static function faq(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(static fn($f) => [
                '@type' => 'Question',
                'name' => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ];
    }

    public static function article(array $item, string $path, string $type = 'BlogPosting'): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'headline' => $item['title'],
            'description' => $item['seo_description'] ?? $item['excerpt'] ?? $item['summary'] ?? '',
            'datePublished' => date('c', strtotime($item['published_at'])),
            'author' => ['@type' => 'Organization', 'name' => $item['author']['name'] ?? 'BRIX Team'],
            'publisher' => ['@type' => 'Organization', 'name' => 'BRIX', 'logo' => ['@type' => 'ImageObject', 'url' => abs_url('/assets/img/brix-mark-dark.png')]],
            'mainEntityOfPage' => abs_url($path),
        ];
    }

    /** @param array<int, array{0:string,1:string}> $crumbs label, path */
    public static function breadcrumbs(array $crumbs): array
    {
        $items = [];
        foreach ($crumbs as $i => [$label, $path]) {
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => abs_url($path)];
        }
        return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }
}
