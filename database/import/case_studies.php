<?php
/**
 * One-time import of the case studies already written for thebrix.io.
 *
 *   php database/import/case_studies.php [path-to-markdown-folder]
 *
 * Reads the Markdown files, splits each into the fields the case study
 * template uses (overview, challenge, solution, implementation, results,
 * FAQs) and writes database/seeds/case_studies.php. Titles, summaries and
 * figures come from the source files unchanged.
 */
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__, 2));
require BASE_PATH . '/app/Support/Markdown.php';

use App\Support\Markdown;

$dir = $argv[1] ?? 'C:/xampp/htdocs/brix_website/thebrix_website/docs/case-studies';

// Per-file details that aren't in the Markdown body. Summaries are the
// meta descriptions already published on thebrix.io.
$meta = [
    'DF_CS_How a Shopify Brand Increased AOV Without Increasing Ad Spend.md' => [
        'slug'     => 'aov-without-ad-spend',
        'title'    => 'How a Shopify Brand Increased AOV Without Increasing Ad Spend',
        'industry' => 'Shopify brand',
        'feature'  => 'Cart upsells and FBT',
        'headline' => ['value' => '+23%', 'label' => 'average order value'],
        'summary'  => 'A Shopify brand grew AOV 23% and ROAS from 3.8x to 4.7x using BRIX cart upsells, Frequently Bought Together and reward tiers, without spending an extra dollar on ads.',
        'client'   => 'A Shopify brand with strong traffic and low basket value',
        'objects'  => [['hoodie', '#6FAE8C'], ['beanie', '#DDA45A'], ['mug', '#4A4E6A']],
        'theme'    => 'violet',
    ],
    'DF_CS_How a Fashion Brand Increased Cart Value.md' => [
        'slug'     => 'complete-look-recommendations',
        'title'    => 'How a Fashion Brand Increased Cart Value with Complete-Look Recommendations',
        'industry' => 'Fashion',
        'feature'  => 'Complete-look recommendations',
        'headline' => ['value' => '+26%', 'label' => 'average order value'],
        'summary'  => 'A fashion brand used BRIX Complete-Look Recommendations to turn single-item orders into full outfits, lifting AOV 26% and generating ₹5.4L in monthly combo revenue.',
        'client'   => 'A fashion brand selling kurtas, T-shirts and jeans',
        'objects'  => [['top', '#E59AAE'], ['pants', '#7DB7E0'], ['bag', '#DDA45A']],
        'theme'    => 'ink',
    ],
    'DF_CS_How a Rewards Progress Bar Increased Cart Value.md' => [
        'slug'     => 'rewards-progress-bar',
        'title'    => 'How a Rewards Progress Bar Increased Cart Value',
        'industry' => 'Shopify store',
        'feature'  => 'Rewards progress bar',
        'headline' => ['value' => '+23%', 'label' => 'average cart value'],
        'summary'  => "A Shopify brand added BRIX's Rewards Progress Bar to its cart drawer and lifted average cart value 23%, with reward-unlock rate jumping from 19% to 47%.",
        'client'   => 'A Shopify store whose shoppers checked out just short of a reward',
        'objects'  => [['box', '#8F6BE8'], ['pouch', '#F08A6B'], ['mug', '#4A4E6A']],
        'theme'    => 'lilac',
    ],
];

$records = [];
foreach ($meta as $file => $m) {
    $path = rtrim($dir, '/\\') . '/' . $file;
    if (!is_readable($path)) {
        fwrite(STDERR, "Missing: $path\n");
        exit(1);
    }
    $md = file_get_contents($path);

    // Split into H2 sections. Text before the first H2 (after the H1) is the intro.
    $lines = preg_split('/\R/', $md);
    $sections = [['title' => '_intro', 'lines' => []]];
    foreach ($lines as $line) {
        if (preg_match('/^#\s+/', $line)) {
            continue; // H1 title, replaced by our own
        }
        if (preg_match('/^##\s+(.*)$/', $line, $mm)) {
            $sections[] = ['title' => Markdown::plain($mm[1]), 'lines' => []];
            continue;
        }
        $sections[count($sections) - 1]['lines'][] = $line;
    }

    $fields = ['overview' => '', 'challenge' => '', 'solution' => '', 'implementation' => '',
               'results' => '', 'why' => '', 'practices' => '', 'conclusion' => ''];
    $metrics = [];
    $faqs = [];

    foreach ($sections as $s) {
        $t = strtolower($s['title']);
        $body = implode("\n", $s['lines']);

        if ($t === '_intro') {
            $fields['overview'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'faq')) {
            $q = null; $a = [];
            foreach ($s['lines'] as $l) {
                if (preg_match('/^###\s+(.*)$/', $l, $mm)) {
                    if ($q) { $faqs[] = ['q' => $q, 'a' => trim(implode(' ', $a))]; }
                    $q = preg_replace('/^\d+\.\s*/', '', Markdown::plain($mm[1]));
                    $a = [];
                } elseif (trim($l) !== '' && $q) {
                    $a[] = Markdown::plain(trim($l));
                }
            }
            if ($q) { $faqs[] = ['q' => $q, 'a' => trim(implode(' ', $a))]; }
        } elseif (str_contains($t, 'result')) {
            $tableLines = array_values(array_filter($s['lines'], static fn($l) => str_starts_with(trim($l), '|')));
            $rows = Markdown::table($tableLines);
            array_shift($rows); // header
            foreach ($rows as $r) {
                $metrics[] = ['label' => $r[0], 'before' => $r[1] ?? '', 'after' => $r[2] ?? ''];
            }
            $rest = array_filter($s['lines'], static fn($l) => !str_starts_with(trim($l), '|'));
            $fields['results'] .= Markdown::toHtml(implode("\n", $rest));
        } elseif (str_starts_with($t, 'why') && (str_contains($t, 'work') || str_contains($t, 'strategy'))) {
            $fields['why'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'challenge')) {
            $fields['challenge'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'implementation')) {
            $fields['implementation'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'solution') || str_contains($t, 'strategy')) {
            $fields['solution'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'best practice')) {
            $fields['practices'] .= Markdown::toHtml($body);
        } elseif (str_contains($t, 'conclusion')) {
            $fields['conclusion'] .= Markdown::toHtml($body);
        } elseif (str_starts_with($t, 'why') && (str_contains($t, 'work') || str_contains($t, 'strategy'))) {
            $fields['why'] .= Markdown::toHtml($body);
        } else {
            // "Why X matters" and similar framing sections belong with the overview.
            $fields['overview'] .= '<h3>' . htmlspecialchars($s['title']) . '</h3>' . Markdown::toHtml($body);
        }
    }

    // Inside a section, ### headings become h4 via toHtml (# -> h2 offset); shift to h3 for the template.
    foreach ($fields as $k => $v) {
        $fields[$k] = preg_replace(['/<h4>/', '/<\/h4>/'], ['<h3>', '</h3>'], $v);
    }

    $records[] = $m + $fields + [
        'metrics'      => $metrics,
        'faqs'         => $faqs,
        'gallery'      => [],
        'seo_title'    => $m['title'] . ' | BRIX Case Study',
        'seo_description' => $m['summary'],
        'status'       => 'published',
        'published_at' => date('Y-m-d H:i:s', filemtime($path)),
        'source'       => 'Imported from thebrix.io case studies',
    ];
}

$out = "<?php\n// Generated by database/import/case_studies.php on " . date('Y-m-d') . ". Re-run the importer instead of editing by hand.\n\nreturn "
    . var_export($records, true) . ";\n";
file_put_contents(BASE_PATH . '/database/seeds/case_studies.php', $out);

foreach ($records as $r) {
    printf("%-32s metrics:%d faqs:%d overview:%d chars\n", $r['slug'], count($r['metrics']), count($r['faqs']), strlen($r['overview']));
}
