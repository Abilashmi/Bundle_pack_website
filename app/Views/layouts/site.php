<?php
/** @var string $content */
$seo = $seo ?? [];
$title = $seo['title'] ?? setting('seo.title');
$desc = $seo['description'] ?? setting('seo.description');
$canonical = abs_url($seo['path'] ?? current_path());
$ogType = $seo['type'] ?? 'website';
$image = !empty($seo['image']) ? abs_url($seo['image']) : null;
$nonce = csp_nonce();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($seo['noindex'])): ?>
<meta name="robots" content="noindex, follow">
<?php endif; ?>
<meta property="og:site_name" content="<?= e(setting('site_name')) ?>">
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($image): ?>
<meta property="og:image" content="<?= e($image) ?>">
<?php endif; ?>
<?php if (!empty($seo['published'])): ?>
<meta property="article:published_time" content="<?= e(date('c', strtotime($seo['published']))) ?>">
<?php endif; ?>
<meta name="twitter:card" content="<?= $image ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#FFFFFF">
<link rel="icon" type="image/png" href="<?= e(asset('img/favicon.png')) ?>">
<link rel="preload" href="/assets/fonts/poppins-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/poppins-800.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<script nonce="<?= e($nonce) ?>">document.documentElement.classList.add('js');</script>
<?php foreach ($seo['jsonld'] ?? [] as $ld): ?>
<script type="application/ld+json" nonce="<?= e($nonce) ?>"><?= json_encode(array_filter($ld, static fn($v) => $v !== null && $v !== []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
<script src="<?= e(asset('vendor/gsap/gsap.min.js')) ?>" defer></script>
<script src="<?= e(asset('vendor/gsap/ScrollTrigger.min.js')) ?>" defer></script>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</head>
<body class="<?= e($bodyClass ?? '') ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?= view('partials/sprite') ?>
<?= view('partials/header') ?>
<main id="main" tabindex="-1">
<?= $content ?>
</main>
<?= view('partials/footer') ?>
</body>
</html>
