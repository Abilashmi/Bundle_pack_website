<?php
/**
 * Seed content for the BRIX AI: Bundles & Upsells website.
 *
 * Homepage copy is taken word for word from preview.html. Header and footer
 * menus follow the layout the team approved. In Phase 3 the installer writes
 * all of this into MySQL and the admin CMS takes over.
 *
 * Empty values are deliberate: anything left blank is hidden on the live site
 * until someone fills it in. Nothing here is invented.
 */

return [

    'settings' => [
        'site_name'     => 'BRIX AI: Bundles & Upsells',
        'tagline'       => 'Bigger orders for Shopify stores, on autopilot.',
        'install_url'   => 'https://apps.shopify.com/thebrix-io', // Shopify App Store listing, used by every install and plan button.
        'install_label' => 'Install Free',
        'contact_email' => 'support@thebrix.io',
        'copyright'     => '© 2026 Brix. Built for Shopify.',
        'footer_note'   => 'BRIX AI: Bundles & Upsells is a Shopify app for product bundles, packs and upsell offers.',
        'social' => [                      // Empty = icon hidden on the live site.
            'x'         => '',
            'linkedin'  => '',
            'youtube'   => '',
            'instagram' => '',
        ],
        'newsletter' => [
            'title' => 'The AOV memo',
            'text'  => 'One tactic a week for bigger orders. No fluff.',
            'fine'  => 'No spam. Just one AOV tactic a week. Unsubscribe anytime.',
        ],
        'seo' => [
            'title'       => 'BRIX AI: Shopify Bundles & Upsells App',
            'description' => 'A Shopify bundle and upsell app. Help shoppers find more products they love with bundles, packs, cart upsells and Frequently Bought Together.',
        ],
    ],

    'nav' => [
        'header' => [
            ['label' => 'Features', 'url' => '/features'],
            ['label' => 'Pricing',  'url' => '/pricing'],
            ['label' => 'Resources', 'children' => [
                ['label' => 'How to use',   'url' => '/how-to-use',   'icon' => 'i-play',  'desc' => 'Set up your first offer in three steps'],
                ['label' => 'Case studies', 'url' => '/case-studies', 'icon' => 'i-chart', 'desc' => 'How Shopify brands grew their orders'],
                ['label' => 'Blog',         'url' => '/blog',         'icon' => 'i-pen',   'desc' => 'Ideas for bundles, packs and upsells'],
                ['label' => 'Guides',       'url' => '/guides',       'icon' => 'i-book',  'desc' => 'Longer reads on bigger orders'],
            ]],
        ],
        'footer_product' => [
            ['label' => 'Features',     'url' => '/features'],
            ['label' => 'Pricing',      'url' => '/pricing'],
            ['label' => 'Case studies', 'url' => '/case-studies'],
            ['label' => 'Blog',         'url' => '/blog'],
            ['label' => 'Guides',       'url' => '/guides'],
            ['label' => 'Tutorials',    'url' => '/tutorials'],
            ['label' => 'Brix AI',      'url' => '/features#ai-offers'],
            ['label' => 'Contact us',   'url' => '/contact'],
        ],
        'footer_legal' => [
            ['label' => 'About',              'url' => '/about'],
            ['label' => 'Contact us',         'url' => '/contact'],
            ['label' => 'Privacy Policy',     'url' => '/privacy'],
            ['label' => 'Terms & Conditions', 'url' => '/terms'],
        ],
    ],

    'hero' => [
        'eyebrow'      => 'BRIX AI: Bundles & Upsells',
        'title_lead'   => 'Shopify Bundle and Upsell App That Helps Shoppers',
        'title_main'   => 'Buy More of What They',
        'title_accent' => 'Love',
        'subtitle'     => 'Make bundles, sell packs and show matching products in your store. It is easy for you and helpful for your shoppers.',
        'secondary'    => ['label' => 'See How It Works', 'url' => '/#how'],
    ],

    // Facts from the pricing and feature copy in preview.html.
    'facts' => [
        ['icon' => 'i-gift',   'text' => 'Free forever plan'],
        ['icon' => 'i-card',   'text' => 'No credit card needed'],
        ['icon' => 'i-percent','text' => 'Zero commissions'],
        ['icon' => 'i-store',  'text' => 'Product and cart pages'],
        ['icon' => 'i-spark',  'text' => 'AI-assisted offers'],
    ],

    'why' => [
        'eyebrow'   => 'Why',
        'title'     => 'Why Do You Need a Bundle and Upsell App?',
        'statement' => 'You work hard to bring people to your store. But many shoppers buy one item and leave.',
        'highlight' => 'buy one item and leave.',
        'after'     => 'They may not see your other products.',
        'body'      => 'BRIX AI helps you show the right products while they shop. This can help you increase your average order value.',
        'glossary'  => ['term' => 'Average order value', 'def' => 'The average amount a shopper spends in one order.'],
        'benefits'  => [
            ['icon' => 'i-search', 'title' => 'Help shoppers find more',            'text' => 'Show them items that match what they are buying.'],
            ['icon' => 'i-layers', 'title' => 'Make shopping easy',                 'text' => 'Put related products together, so shoppers do not have to search for them.'],
            ['icon' => 'i-tag',    'title' => 'Give shoppers a reason to add more', 'text' => 'Offer a better price on bundles and packs.'],
        ],
    ],

    'features_intro' => [
        'eyebrow' => 'Features',
        'title'   => 'What Can You Do With BRIX AI?',
        'lead'    => 'BRIX AI is an app for Shopify stores. It helps you show shoppers more products they may like. The features you get depend on your plan.',
    ],

    // Each feature shows its live widget from database/seeds/demo.php.
    // layout: wide = full width, card = half width (pairs sit side by side), dark = black card.
    'features' => [
        ['key' => 'bundles', 'layout' => 'wide', 'widget' => 'bundle', 'title' => 'Make Your Own Product Bundles',
         'what' => 'Shoppers pick products from different collections and make their own combo.',
         'why'  => 'They get to choose what they like and enjoy your bundle discount.',
         'plan' => 'Lite and Starter'],
        ['key' => 'packs', 'layout' => 'card', 'widget' => 'packs', 'title' => 'Sell Packs With Quantity Discounts',
         'what' => 'You give a better price when shoppers buy more.',
         'why'  => 'Shoppers can save on items they use often.',
         'plan' => 'Lite and Starter'],
        ['key' => 'upsell', 'layout' => 'card', 'widget' => 'cart', 'title' => 'Add a Cart Upsell',
         'what' => 'The cart shows more products before shoppers pay.',
         'why'  => 'They can add a useful item right away.',
         'plan' => 'Free, Lite and Starter'],
        ['key' => 'fbt', 'layout' => 'wide', 'widget' => 'fbt', 'title' => 'Show Frequently Bought Together Products',
         'what' => 'Matching items show on product pages and cart pages.',
         'why'  => 'Shoppers can quickly see what goes well together.',
         'plan' => 'Starter only'],
        ['key' => 'ai', 'layout' => 'dark', 'widget' => 'ai', 'title' => 'Make Offers With AI',
         'what' => 'You type what you want, and BRIX AI helps you set up the offer.',
         'why'  => 'You have a simple place to start.',
         'plan' => 'Starter only'],
    ],

    // The /features page, word for word from features.html. Each item shows a live widget
    // from database/seeds/demo.php; id is the anchor other pages link to.
    'features_page' => [
        'eyebrow' => 'Features',
        'title'   => 'Shopify Bundle and Upsell Features',
        'accent'  => 'Made Simple',
        'lead'    => 'See what each feature does, why it helps and which plan has it.',
        'seo'     => [
            'title'       => 'Shopify Bundle and Upsell Features | BRIX AI',
            'description' => 'BRIX AI features: cart upsell, coupons, progress bar, product packs, bundles, Frequently Bought Together and AI offer creation.',
        ],
        'items' => [
            ['id' => 'cart-upsell', 'widget' => 'cart', 'eyebrow' => 'Cart Upsell', 'title' => 'Show More Products in the Cart',
             'what' => 'The cart shows more products before shoppers pay.',
             'why'  => 'They can add a useful item right away.',
             'example' => 'A shopper has a phone in the cart and sees a matching case.',
             'plan' => 'Free, Lite and Starter'],
            ['id' => 'coupons', 'widget' => 'coupons', 'eyebrow' => 'Coupons', 'title' => 'Show Your Coupons in the Cart',
             'what' => 'Shoppers see your coupons in the cart.',
             'why'  => 'They can find an offer without leaving the cart.',
             'example' => 'A shopper sees your festival coupon before checkout.',
             'plan' => 'Free, Lite and Starter'],
            ['id' => 'progress-bar', 'widget' => 'progress', 'eyebrow' => 'Progress Bar', 'title' => 'Show How Close Shoppers Are to a Reward',
             'what' => 'A bar shows shoppers how close they are to a reward.',
             'why'  => 'They know how much more to add to get it.',
             'example' => 'A shopper adds one more item to get free shipping.',
             'plan' => 'Free, Lite and Starter'],
            ['id' => 'packs', 'widget' => 'packs', 'eyebrow' => 'Product Packs', 'title' => 'Sell Packs With Quantity Discounts',
             'what' => 'You give a better price when shoppers buy more.',
             'why'  => 'Shoppers can save on items they use often.',
             'example' => 'A food store offers a pack of 1, 2 or 3.',
             'plan' => 'Lite and Starter'],
            ['id' => 'bundles', 'widget' => 'bundle', 'eyebrow' => 'Product Bundles', 'title' => 'Let Shoppers Make Their Own Bundle',
             'what' => 'Shoppers pick products from different collections and make their own combo.',
             'why'  => 'They get to choose what they like and enjoy your bundle discount.',
             'example' => 'A shopper picks a top, pants and a bag to make one full look.',
             'plan' => 'Lite and Starter'],
            ['id' => 'frequently-bought-together', 'widget' => 'fbt', 'eyebrow' => 'Frequently Bought Together', 'title' => 'Show Products That Go Well Together',
             'what' => 'Matching items show on product pages and cart pages.',
             'why'  => 'Shoppers can quickly see what goes well together.',
             'example' => 'A beauty store shows a serum and cream next to a face wash.',
             'plan' => 'Starter only'],
            ['id' => 'ai-offers', 'widget' => 'ai', 'eyebrow' => 'BRIX AI', 'title' => 'Make Offers With Help From BRIX AI',
             'what' => 'You type what you want, and BRIX AI helps you set up the offer.',
             'why'  => 'You have a simple place to start.',
             'example' => 'You type: Make a skin care bundle with my face wash, serum and cream.',
             'plan' => 'Starter only'],
        ],
        'cta' => [
            'title'  => 'Find the Right Plan for Your Store',
            'text'   => 'Start free. Upgrade when you need more.',
            'button' => ['label' => 'See Pricing', 'url' => '/pricing'],
        ],
    ],

    'how' => [
        'eyebrow' => 'How',
        'title'   => 'How Does BRIX AI Work?',
        'steps'   => [
            ['title' => 'Install the app', 'text' => 'Add BRIX AI to your Shopify store.'],
            ['title' => 'Make your offer', 'text' => 'Pick your products or tell BRIX AI your idea.'],
            ['title' => 'Go live',         'text' => 'Check your offer, then show it to shoppers.'],
        ],
    ],

    'who' => [
        'eyebrow' => 'Who',
        'title'   => 'Who Is BRIX AI For?',
        'lead'    => 'BRIX AI is for Shopify store owners who sell products that go well together.',
        'stores'  => [
            ['key' => 'fashion',     'icon' => 'i-shirt', 'title' => 'Fashion stores',     'text' => 'Sell a top, pants and a bag as one full look.'],
            ['key' => 'beauty',      'icon' => 'i-drop',  'title' => 'Beauty stores',      'text' => 'Put a face wash, serum and cream together for daily skin care.'],
            ['key' => 'food',        'icon' => 'i-bowl',  'title' => 'Food stores',        'text' => 'Let shoppers pick their favorite flavors or buy a bigger pack.'],
            ['key' => 'electronics', 'icon' => 'i-phone', 'title' => 'Electronics stores', 'text' => 'Show a case or charger that works with a phone.'],
        ],
    ],

    'pricing' => [
        'eyebrow' => 'Pricing',
        'title'   => 'How Much Does BRIX AI Cost?',
        'lead'    => 'You can start for free. Pick a paid plan when you need bundles or packs.',
        // The /pricing page, word for word from pricing.html.
        'page' => [
            'title'  => 'Simple Pricing for Your',
            'accent' => 'Shopify Store',
            'lead'   => 'Start for free. All plans have unlimited orders.',
            'seo'    => [
                'title'       => 'BRIX AI Pricing | Shopify Bundle and Upsell App',
                'description' => 'BRIX AI pricing: Free, $9 for packs and bundles, or $29 with Frequently Bought Together and BRIX AI. Unlimited orders on all plans.',
            ],
        ],
        'plans' => [
            [
                'key' => 'free', 'name' => 'Free', 'badge' => 'FREE FOREVER',
                'month' => 0, 'year' => null,
                'note' => 'No credit card needed', 'range' => 'Unlimited orders',
                'features' => [
                    ['text' => 'Zero Commissions & No Extra Charges'],
                    ['text' => 'Cart Upsell'],
                    ['text' => 'Coupons'],
                    ['text' => 'Progress Bar'],
                    ['text' => 'Shows a “Powered by BRIX” watermark', 'off' => true],
                ],
                'cta' => 'Install Free', 'popular' => false,
            ],
            [
                'key' => 'lite', 'name' => 'Lite', 'badge' => '',
                'month' => 9, 'year' => 90,
                'note' => 'or $90 billed yearly', 'range' => 'Unlimited orders',
                'features' => [
                    ['text' => 'Everything in Free'],
                    ['text' => 'Product Packs', 'strong' => true],
                    ['text' => 'Product Bundles', 'strong' => true],
                    ['text' => 'No “Powered by BRIX” watermark'],
                ],
                'cta' => 'Start Free Trial', 'popular' => false,
            ],
            [
                'key' => 'starter', 'name' => 'Starter', 'badge' => 'MOST POPULAR',
                'month' => 29, 'year' => 290,
                'note' => 'or $290 billed yearly', 'range' => 'Unlimited orders',
                'features' => [
                    ['text' => 'Everything in Lite'],
                    ['text' => 'Frequently Bought Together', 'strong' => true],
                    ['text' => 'BRIX AI offer creation', 'strong' => true],
                    ['text' => 'AI prompt based feature updates: 30 credits'],
                    ['text' => 'No “Powered by BRIX” watermark'],
                ],
                'cta' => 'Start Free Trial', 'popular' => true,
            ],
        ],
        // Rows for the comparison table on /pricing. true = included, false = not included.
        'compare' => [
            ['label' => 'Monthly price',               'values' => ['$0', '$9', '$29']],
            ['label' => 'Billed yearly',               'values' => ['Free', '$90', '$290']],
            ['label' => 'Orders',                      'values' => ['Unlimited', 'Unlimited', 'Unlimited']],
            ['label' => 'Cart Upsell',                 'values' => [true, true, true]],
            ['label' => 'Coupons',                     'values' => [true, true, true]],
            ['label' => 'Progress Bar',                'values' => [true, true, true]],
            ['label' => 'Product Packs',               'values' => [false, true, true]],
            ['label' => 'Product Bundles',             'values' => [false, true, true]],
            ['label' => 'Frequently Bought Together',  'values' => [false, false, true]],
            ['label' => 'BRIX AI offer creation',      'values' => [false, false, true]],
            ['label' => 'AI prompt based feature update credits', 'values' => [false, false, '30']],
            ['label' => '“Powered by BRIX” watermark', 'values' => ['Shown', 'Removed', 'Removed']],
            ['label' => 'Commissions',                 'values' => ['Zero', 'Zero', 'Zero']],
        ],
        'which' => [
            'eyebrow' => 'Which Plan',
            'title'   => 'Which Plan Is Right for You?',
            'items'   => [
                ['plan' => 'free',    'title' => 'Pick Free',    'text' => 'You want Cart Upsell, Coupons and a Progress Bar.'],
                ['plan' => 'lite',    'title' => 'Pick Lite',    'text' => 'You also want to sell product packs and bundles.'],
                ['plan' => 'starter', 'title' => 'Pick Starter', 'text' => 'You also want Frequently Bought Together and BRIX AI.'],
            ],
        ],
        'cta' => [
            'title'  => 'Start With the Free Plan',
            'text'   => 'Try Cart Upsell, Coupons and a Progress Bar in your store.',
            'button' => ['label' => 'View Plans', 'url' => '#plans'],
        ],
    ],

    // home = shown on the homepage, pricing = shown on /pricing. Order is kept on both.
    'faqs' => [
        ['q' => 'What is a product bundle?', 'a' => 'A product bundle is a group of products that shoppers buy together.', 'home' => true, 'pricing' => false],
        ['q' => 'What is an upsell in this app?', 'a' => 'It is when you show shoppers more products that they may want to add to their order.', 'home' => true, 'pricing' => false],
        ['q' => 'Is there a free plan?', 'a' => 'Yes. The Free plan has Cart Upsell, Coupons and a Progress Bar, with unlimited orders.', 'home' => true, 'pricing' => true],
        ['q' => 'Which plans have product packs and bundles?', 'a' => 'The $9 Lite plan and the $29 Starter plan have both.', 'home' => true, 'pricing' => true],
        ['q' => 'Which plan has Frequently Bought Together?', 'a' => 'Only the $29 Starter plan has Frequently Bought Together.', 'home' => false, 'pricing' => true],
        ['q' => 'Which plan has BRIX AI?', 'a' => 'BRIX AI offer creation is only in the $29 Starter plan.', 'home' => false, 'pricing' => true],
        ['q' => 'Is there an order limit?', 'a' => 'No. All plans have unlimited orders.', 'home' => false, 'pricing' => true],
        ['q' => 'Can I pay each year?', 'a' => 'Yes. Lite is $90 billed yearly. Starter is $290 billed yearly.', 'home' => false, 'pricing' => true],
        ['q' => 'Do paid plans show the BRIX watermark?', 'a' => 'No. Lite and Starter do not show the “Powered by BRIX” watermark.', 'home' => false, 'pricing' => true],
        ['q' => 'Can shoppers pick products from different collections?', 'a' => 'Yes. They can use the bundle builder to make their own combo.', 'home' => true, 'pricing' => false],
        ['q' => 'Will I sell more with BRIX AI?', 'a' => 'It helps you show more products to shoppers. Sales depend on your products, prices and offers.', 'home' => true, 'pricing' => false],
        ['q' => 'Does BRIX AI take money from my sales?', 'a' => 'No. There are zero commissions and no extra charges.', 'home' => true, 'pricing' => true],
    ],

    'cta' => [
        'title' => 'Help Your Shoppers Find Their Next Favorite',
        'text'  => 'Start free with Cart Upsell, Coupons and a Progress Bar. Add packs and bundles when you are ready.',
    ],

    // None yet. The homepage section stays hidden until there is at least one.
    'testimonials' => [],
    'logos'        => [],

    'post_types' => [
        'blog'      => ['label' => 'Blog',      'singular' => 'Article',  'path' => '/blog',      'title' => 'The BRIX blog',
                        'lead' => 'Ideas for bundles, packs and upsells, written for Shopify store owners.'],
        'guides'    => ['label' => 'Guides',    'singular' => 'Guide',    'path' => '/guides',    'title' => 'Guides',
                        'lead' => 'Longer reads that help you plan offers and choose what fits your store.'],
        'tutorials' => ['label' => 'Tutorials', 'singular' => 'Tutorial', 'path' => '/tutorials', 'title' => 'Tutorials',
                        'lead' => 'Step-by-step help for setting up and running BRIX AI in your store.'],
    ],

    'pages' => [
        'about' => [
            'title' => 'About BRIX AI',
            'lead'  => 'BRIX AI is an app for Shopify stores. It helps you show shoppers more products they may like.',
            'body'  => '<h2>What BRIX AI does</h2>'
                . '<p>BRIX AI: Bundles &amp; Upsells is a Shopify app for product bundles, packs and upsell offers. You can use it to:</p>'
                . '<ul><li>Make product bundles</li><li>Sell product packs</li><li>Show more products in the cart</li><li>Show items that go well together</li><li>Get help from AI to make an offer</li></ul>'
                . '<p>The features you get depend on your plan.</p>'
                . '<h2>Who it is for</h2>'
                . '<p>BRIX AI is for Shopify store owners who sell products that go well together: fashion, beauty, food and electronics stores, and any shop where one item naturally leads to another.</p>'
                . '<h2>How we charge</h2>'
                . '<p>You can start for free. There are zero commissions and no extra charges. Pick a paid plan when you need bundles or packs.</p>',
        ],
        'privacy' => ['title' => 'Privacy Policy',     'lead' => '', 'body' => ''],
        'terms'   => ['title' => 'Terms & Conditions', 'lead' => '', 'body' => ''],
    ],
];
