<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Content;
use App\Core\View;
use App\Support\Schema;

/** Blog, guides and tutorials: one listing template, one article template. */
final class PostController
{
    public function index(string $type, ?string $category = null, ?string $tag = null): void
    {
        $meta = Content::postTypes()[$type];
        $q = trim((string) ($_GET['q'] ?? ''));
        $q = mb_substr($q, 0, 80);

        $posts = Content::posts($type, ['category' => $category, 'tag' => $tag, 'q' => $q]);
        $categories = Content::categories($type);

        if ($category && !isset($categories[$category])) {
            (new SiteController())->notFound();
            return;
        }

        $heading = $meta['title'];
        $filterLabel = null;
        if ($category) {
            $filterLabel = $categories[$category]['label'];
        } elseif ($tag) {
            foreach (Content::posts($type) as $p) {
                foreach ($p['tags'] as $t) {
                    if (Content::slug($t) === $tag) {
                        $filterLabel = '#' . $t;
                    }
                }
            }
            if (!$filterLabel) {
                (new SiteController())->notFound();
                return;
            }
        }

        $path = $meta['path'] . ($category ? '/category/' . $category : '') . ($tag ? '/tag/' . $tag : '');
        $showFeatured = !$category && !$tag && $q === '' && count($posts) > 0;

        View::render('pages/posts', [
            'type' => $type,
            'meta' => $meta,
            'posts' => $posts,
            'featured' => $showFeatured ? $posts[0] : null,
            'rest' => $showFeatured ? array_slice($posts, 1) : $posts,
            'categories' => $categories,
            'activeCategory' => $category,
            'filterLabel' => $filterLabel,
            'q' => $q,
            'heading' => $heading,
            'allTypes' => Content::postTypes(),
            'seo' => [
                'title' => ($filterLabel ? $filterLabel . ' · ' : '') . $meta['title'] . ' | ' . setting('site_name'),
                'description' => $meta['lead'],
                'path' => $path,
                'noindex' => $q !== '' || count($posts) === 0,
                'jsonld' => [Schema::breadcrumbs([['Home', '/'], [$meta['label'], $meta['path']]])],
            ],
        ]);
    }

    public function show(string $type, string $slug): void
    {
        $post = Content::post($type, $slug);
        if (!$post) {
            (new SiteController())->notFound();
            return;
        }
        $meta = Content::postTypes()[$type];
        $path = $meta['path'] . '/' . $post['slug'];

        View::render('pages/post', [
            'post' => $post,
            'type' => $type,
            'meta' => $meta,
            'related' => Content::related($post, 3),
            'url' => abs_url($path),
            'bodyClass' => 'page-article',
            'seo' => [
                'title' => $post['seo_title'] ?: $post['title'],
                'description' => $post['seo_description'] ?: $post['excerpt'],
                'path' => $path,
                'type' => 'article',
                'published' => $post['published_at'],
                'noindex' => $post['status'] !== 'published',
                'jsonld' => [
                    Schema::article($post, $path, $type === 'blog' ? 'BlogPosting' : 'Article'),
                    Schema::breadcrumbs([['Home', '/'], [$meta['label'], $meta['path']], [$post['title'], $path]]),
                ],
            ],
        ]);
    }
}
