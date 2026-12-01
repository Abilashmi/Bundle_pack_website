<?php
declare(strict_types=1);

use App\Controllers\CaseStudyController;
use App\Controllers\PostController;
use App\Controllers\SiteController;
use App\Core\Router;

$r = new Router();
$site = new SiteController();
$posts = new PostController();
$cases = new CaseStudyController();

$r->get('/', fn() => $site->home());
$r->get('/features', fn() => $site->features());
$r->get('/pricing', fn() => $site->pricing());
$r->get('/how-to-use', fn() => $site->howToUse());
$r->get('/contact', fn() => $site->contact());
$r->get('/about', fn() => $site->page('about'));
$r->get('/privacy', fn() => $site->page('privacy'));
$r->get('/terms', fn() => $site->page('terms'));

$r->get('/case-studies', fn() => $cases->index());
$r->get('/case-studies/{slug}', fn(string $slug) => $cases->show($slug));

// Blog, guides and tutorials share one set of templates.
foreach (['blog', 'guides', 'tutorials'] as $type) {
    $r->get("/$type", fn() => $posts->index($type));
    $r->get("/$type/category/{slug}", fn(string $slug) => $posts->index($type, category: $slug));
    $r->get("/$type/tag/{slug}", fn(string $slug) => $posts->index($type, tag: $slug));
    $r->get("/$type/{slug}", fn(string $slug) => $posts->show($type, $slug));
}

$r->notFound(fn() => $site->notFound());

return $r;
