<?php
declare(strict_types=1);

namespace App;

/**
 * Read access to site content.
 *
 * Phase 2 reads the seed files in database/seeds. Phase 3 moves the same
 * structures into MySQL and swaps the bodies of these methods for queries,
 * so controllers and views don't change.
 */
final class Content
{
    private static ?array $data = null;

    private static function data(): array
    {
        if (self::$data === null) {
            self::$data = require BASE_PATH . '/database/seeds/content.php';
            self::$data['case_studies'] = require BASE_PATH . '/database/seeds/case_studies.php';
            self::$data['posts'] = require BASE_PATH . '/database/seeds/posts.php';
            self::$data['demo'] = require BASE_PATH . '/database/seeds/demo.php';
        }
        return self::$data;
    }

    /** Dot-notation lookup into settings, e.g. setting('social.x'). */
    public static function setting(string $key, $default = null)
    {
        $value = self::data()['settings'];
        foreach (explode('.', $key) as $part) {
            if (!is_array($value) || !array_key_exists($part, $value)) {
                return $default;
            }
            $value = $value[$part];
        }
        return $value;
    }

    public static function get(string $group, $default = [])
    {
        return self::data()[$group] ?? $default;
    }

    public static function nav(string $menu): array
    {
        return self::data()['nav'][$menu] ?? [];
    }

    private static function visible(array $item): bool
    {
        if (config('show_drafts')) {
            return true;
        }
        return ($item['status'] ?? 'draft') === 'published'
            && strtotime($item['published_at'] ?? 'now') <= time();
    }

    private static function byDateDesc(array $items): array
    {
        usort($items, static fn($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
        return $items;
    }

    /* ---------- Case studies ---------- */

    public static function caseStudies(?string $industry = null): array
    {
        $items = array_filter(self::data()['case_studies'], [self::class, 'visible']);
        if ($industry) {
            $items = array_filter($items, static fn($c) => self::slug($c['industry']) === $industry);
        }
        return self::byDateDesc(array_values($items));
    }

    public static function caseStudy(string $slug): ?array
    {
        foreach (self::caseStudies() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    /** Industries that have at least one visible case study, as slug => label. */
    public static function industries(): array
    {
        $out = [];
        foreach (self::caseStudies() as $c) {
            $out[self::slug($c['industry'])] = $c['industry'];
        }
        return $out;
    }

    /* ---------- Posts: blog, guides, tutorials ---------- */

    public static function postTypes(): array
    {
        return self::data()['post_types'];
    }

    public static function posts(string $type, array $filter = []): array
    {
        $items = array_filter(
            self::data()['posts'],
            static fn($p) => $p['type'] === $type && self::visible($p)
        );

        if (!empty($filter['category'])) {
            $items = array_filter($items, static fn($p) => self::slug($p['category']) === $filter['category']);
        }
        if (!empty($filter['tag'])) {
            $items = array_filter($items, static fn($p) => in_array($filter['tag'], array_map([self::class, 'slug'], $p['tags']), true));
        }
        if (!empty($filter['q'])) {
            $q = mb_strtolower($filter['q']);
            $items = array_filter($items, static function ($p) use ($q) {
                $hay = mb_strtolower($p['title'] . ' ' . $p['excerpt'] . ' ' . strip_tags($p['body']) . ' ' . implode(' ', $p['tags']));
                return str_contains($hay, $q);
            });
        }
        return self::byDateDesc(array_values($items));
    }

    public static function post(string $type, string $slug): ?array
    {
        foreach (self::posts($type) as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    /** Categories used by visible posts of one type, as slug => [label, count]. */
    public static function categories(string $type): array
    {
        $out = [];
        foreach (self::posts($type) as $p) {
            $s = self::slug($p['category']);
            $out[$s] ??= ['label' => $p['category'], 'count' => 0];
            $out[$s]['count']++;
        }
        ksort($out);
        return $out;
    }

    public static function related(array $post, int $limit = 3): array
    {
        $pool = array_filter(self::data()['posts'], static fn($p) => $p['slug'] !== $post['slug'] && self::visible($p));
        usort($pool, static function ($a, $b) use ($post) {
            $score = static fn($p) => ($p['category'] === $post['category'] ? 2 : 0)
                + count(array_intersect($p['tags'], $post['tags']))
                + ($p['type'] === $post['type'] ? 1 : 0);
            return $score($b) <=> $score($a) ?: strcmp($b['published_at'], $a['published_at']);
        });
        return array_slice($pool, 0, $limit);
    }

    /** Latest visible posts across all types, for the homepage. */
    public static function latestPosts(int $limit = 3): array
    {
        $items = array_filter(self::data()['posts'], [self::class, 'visible']);
        $items = self::byDateDesc(array_values($items));
        usort($items, static fn($a, $b) => (int) !empty($b['featured']) <=> (int) !empty($a['featured']));
        return array_slice($items, 0, $limit);
    }

    /* ---------- Live widget demo ---------- */

    /** One demo product with its handle and image path. */
    public static function demoProduct(string $handle): array
    {
        $p = self::data()['demo']['products'][$handle];
        return $p + ['handle' => $handle, 'img' => asset('img/demo/' . $handle . '.webp')];
    }

    /** Everything the demo script needs, with image URLs resolved. */
    public static function demoData(): array
    {
        $demo = self::data()['demo'];
        foreach (array_keys($demo['products']) as $h) {
            $demo['products'][$h] = self::demoProduct($h);
        }
        return $demo;
    }

    /* ---------- Pages ---------- */

    public static function page(string $slug): ?array
    {
        return self::data()['pages'][$slug] ?? null;
    }

    public static function slug(string $text): string
    {
        $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
        return $s !== '' ? $s : 'item';
    }
}
