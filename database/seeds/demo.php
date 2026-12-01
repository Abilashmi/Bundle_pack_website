<?php
/**
 * Live widget demo on the homepage.
 *
 * Products, names and prices are sample data from Shopify's mock.shop demo
 * catalog "Routine Counter" (a fictional skincare store). Images live in
 * public/assets/img/demo/. Discounts here are demo values; merchants set
 * their own in the app. Swap these for your own demo store at any time.
 */

return [
    'currency' => '$',
    'source'   => 'Sample products from a demo Shopify store',

    'products' => [
        'first-light'       => ['title' => 'First Light',       'type' => 'Vitamin C Serum',       'price' => 26.00],
        'water-thread'      => ['title' => 'Water Thread',      'type' => 'Hyaluronic Acid Serum', 'price' => 18.00],
        'cloud-drift'       => ['title' => 'Cloud Drift',       'type' => 'Gel Moisturizer',       'price' => 20.00],
        'tender-orbit'      => ['title' => 'Tender Orbit',      'type' => 'Eye Cream',             'price' => 18.00],
        'fresh-current'     => ['title' => 'Fresh Current',     'type' => 'Gel Cleanser',          'price' => 16.00],
        'soft-start'        => ['title' => 'Soft Start',        'type' => 'Cream Cleanser',        'price' => 18.00],
        'daily-equilibrium' => ['title' => 'Daily Equilibrium', 'type' => 'Niacinamide Serum',     'price' => 17.00],
        'late-layer'        => ['title' => 'Late Layer',        'type' => 'Peptide Serum',         'price' => 28.00],
        'comfort-fold'      => ['title' => 'Comfort Fold',      'type' => 'Rich Face Cream',       'price' => 26.00],
        'easy-layer'        => ['title' => 'Easy Layer',        'type' => 'Face Lotion',           'price' => 21.00],
        'fold-and-pause'    => ['title' => 'Fold & Pause',      'type' => 'Sheet Mask',            'price' => 4.00],
        'rolling-pause'     => ['title' => 'Rolling Pause',     'type' => 'Facial Roller',         'price' => 18.00],
        'slow-contour'      => ['title' => 'Slow Contour',      'type' => 'Gua Sha Tool',          'price' => 14.00],
        'clean-scoop'       => ['title' => 'Clean Scoop',       'type' => 'Mask Spatula',          'price' => 6.00],
        'mineral-reset'     => ['title' => 'Mineral Reset',     'type' => 'Clay Mask',             'price' => 18.00],
        'jelly-break'       => ['title' => 'Jelly Break',       'type' => 'Rinse-Off Gel Mask',    'price' => 19.00],
        'pillow-pause'      => ['title' => 'Pillow Pause',      'type' => 'Overnight Cream Mask',  'price' => 24.00],
    ],

    // Cart drawer: what the cart starts with, and what the cart upsell suggests.
    'cart' => [
        'start'  => ['first-light'],
        'upsell' => ['water-thread', 'cloud-drift', 'tender-orbit'],
    ],

    'bundle' => [
        'title'    => 'Build your evening routine',
        'name'     => 'Evening routine bundle',
        'discount' => 15,
        'steps'    => [
            ['label' => 'Cleanse',    'items' => ['fresh-current', 'soft-start']],
            ['label' => 'Treat',      'items' => ['daily-equilibrium', 'late-layer']],
            ['label' => 'Moisturize', 'items' => ['comfort-fold', 'easy-layer']],
        ],
    ],

    'packs' => [
        'product' => 'fold-and-pause',
        'tiers'   => [
            ['qty' => 1,  'price' => 4.00],
            ['qty' => 5,  'price' => 17.00],
            ['qty' => 10, 'price' => 30.00, 'best' => true],
        ],
    ],

    'fbt' => [
        'main'  => 'rolling-pause',
        'items' => ['slow-contour', 'clean-scoop', 'mineral-reset'],
    ],

    // AI offer assistant chat. Replies are scripted: the demo reads the request for
    // product words, a discount (e.g. "15%") and pack sizes (e.g. "buy 3"), then builds
    // the offer from these groups. Groups are checked in order; the first match wins.
    'ai' => [
        'credits'     => 10,   // demo budget only; the Starter plan includes 30 AI prompt credits
        'greeting'    => 'Hi, I am BRIX AI. Tell me what you want to sell more of, and I will set up the offer for you.',
        'suggestions' => ['Make a mask night bundle with 10% off', 'Buy 3 serums and save 15%', 'Bundle a morning routine'],
        'tweaks'      => ['Make the discount bigger', 'Swap a product', 'Add it to my cart'],
        'groups' => [
            'mask'        => ['words' => ['mask', 'sheet', 'clay', 'overnight'], 'label' => 'masks', 'name' => 'Mask night set',
                              'items' => ['mineral-reset', 'jelly-break', 'pillow-pause', 'fold-and-pause']],
            'serum'       => ['words' => ['serum', 'vitamin', 'niacinamide', 'peptide', 'hyaluronic'], 'label' => 'serums', 'name' => 'Serum trio',
                              'items' => ['first-light', 'water-thread', 'daily-equilibrium', 'late-layer']],
            'cleanser'    => ['words' => ['cleanser', 'cleanse', 'wash', 'cleansing'], 'label' => 'cleansers', 'name' => 'Clean start duo',
                              'items' => ['fresh-current', 'soft-start']],
            'moisturizer' => ['words' => ['moistur', 'cream', 'lotion', 'hydrat'], 'label' => 'moisturizers', 'name' => 'Hydration set',
                              'items' => ['cloud-drift', 'comfort-fold', 'easy-layer']],
            'eye'         => ['words' => ['eye'], 'label' => 'eye care products', 'name' => 'Eye care pair',
                              'items' => ['tender-orbit', 'water-thread']],
            'tools'       => ['words' => ['tool', 'roller', 'gua', 'massage', 'spatula'], 'label' => 'tools', 'name' => 'Facial tool kit',
                              'items' => ['rolling-pause', 'slow-contour', 'clean-scoop']],
            'morning'     => ['words' => ['morning', 'daytime', 'day '], 'label' => 'morning steps', 'name' => 'Morning routine',
                              'items' => ['fresh-current', 'first-light', 'cloud-drift']],
            'evening'     => ['words' => ['evening', 'night', 'bedtime'], 'label' => 'evening steps', 'name' => 'Evening routine',
                              'items' => ['soft-start', 'late-layer', 'comfort-fold']],
        ],
        'fallback' => ['name' => 'Bestseller trio', 'items' => ['first-light', 'cloud-drift', 'water-thread']],
    ],

    // Coupons shown in the cart (/features). Sample codes for the demo store only.
    'coupons' => [
        ['code' => 'SAVE10',   'text' => '10% off your order'],
        ['code' => 'FREESHIP', 'text' => 'Free shipping on this order'],
    ],

    // Progress bar widget on /features: quick adds that move the shared cart's bar.
    'progress' => ['add' => ['fold-and-pause', 'water-thread', 'comfort-fold']],

    // Rewards progress bar in the cart drawer. Thresholds use the merchandise subtotal.
    'rewards' => [
        'shipping' => 5.00,          // shipping cost until free shipping unlocks
        'timer'    => 899,           // offer countdown in seconds (14:59), restarts at zero
        'tiers'    => [
            ['at' => 40,  'type' => 'shipping', 'label' => 'Free shipping', 'icon' => 'i-truck'],
            ['at' => 70,  'type' => 'gift',     'label' => 'Free gift',     'icon' => 'i-gift', 'product' => 'clean-scoop'],
            ['at' => 100, 'type' => 'discount', 'label' => '10% off',       'icon' => 'i-percent', 'value' => 10],
        ],
    ],
];
