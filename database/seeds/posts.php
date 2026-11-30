<?php
/**
 * Starter articles, written from the facts in preview.html (FAQ, features,
 * plans). All are drafts: review them, then publish from the CMS.
 * type: blog | guides | tutorials
 */

$team = ['name' => 'BRIX Team', 'role' => 'BRIX AI', 'initials' => 'BT'];

return [
    [
        'type' => 'blog',
        'slug' => 'what-is-a-product-bundle',
        'title' => 'What Is a Product Bundle? A Plain Guide for Shopify Stores',
        'excerpt' => 'A product bundle is a group of products that shoppers buy together. Here is how bundles and packs work, with ideas for four kinds of stores.',
        'category' => 'Bundles',
        'tags' => ['Bundles', 'Packs', 'Basics'],
        'author' => $team,
        'status' => 'draft',
        'featured' => true,
        'published_at' => '2026-11-28 09:00:00',
        'cover' => null,
        'cover_objects' => [['top', '#E59AAE'], ['pants', '#7DB7E0'], ['bag', '#DDA45A']],
        'cover_theme' => 'violet',
        'seo_title' => 'What Is a Product Bundle? | BRIX AI',
        'seo_description' => 'A product bundle is a group of products that shoppers buy together. Learn how bundles and packs work in a Shopify store.',
        'body' => <<<HTML
<p>A product bundle is a group of products that shoppers buy together. Instead of buying a top today and coming back for pants next month, a shopper gets the full set in one order.</p>
<h2>Two kinds of bundles</h2>
<h3>Bundles shoppers build themselves</h3>
<p>With a bundle builder, shoppers pick products from different collections and make their own combo. They choose what they like, and you can reward the combo with a bundle discount.</p>
<h3>Packs of the same product</h3>
<p>Packs suit items people use often. You give a better price when shoppers buy more of the same item, so they save on things they would buy again anyway.</p>
<h2>Bundle ideas by store type</h2>
<ul>
<li><strong>Fashion:</strong> sell a top, pants and a bag as one full look.</li>
<li><strong>Beauty:</strong> put a face wash, serum and cream together for daily skin care.</li>
<li><strong>Food:</strong> let shoppers pick their favorite flavors or buy a bigger pack.</li>
<li><strong>Electronics:</strong> show a case or charger that works with a phone.</li>
</ul>
<h2>What makes a bundle work</h2>
<ol>
<li><strong>The items belong together.</strong> A shopper should see at a glance why these products sit side by side.</li>
<li><strong>The reason to buy is clear.</strong> A better price, a complete look, or a routine that is ready to use.</li>
<li><strong>It is easy to change.</strong> Letting shoppers swap one item keeps the bundle useful for more people.</li>
</ol>
<h2>How BRIX AI helps</h2>
<p>BRIX AI lets you make bundles and sell packs in your Shopify store. Bundles are on the Lite and Starter plans, and packs are on Starter. If you are not sure where to start, type your idea and BRIX AI helps you set up the offer.</p>
<p>Bundles help shoppers see more of your products. How much more they buy still depends on your products, prices and offers.</p>
HTML,
    ],
    [
        'type' => 'blog',
        'slug' => 'what-is-a-cart-upsell',
        'title' => 'What Is a Cart Upsell, and Why Does It Belong in the Cart?',
        'excerpt' => 'An upsell shows shoppers more products they may want to add to their order. Here is why the cart is a good place for it, and how to keep it helpful.',
        'category' => 'Upsells',
        'tags' => ['Upsells', 'Cart', 'Basics'],
        'author' => $team,
        'status' => 'draft',
        'featured' => false,
        'published_at' => '2026-11-26 09:00:00',
        'cover' => null,
        'cover_objects' => [['phone', '#7DB7E0'], ['case', '#8F6BE8'], ['charger', '#9AA3B5']],
        'cover_theme' => 'ink',
        'seo_title' => 'What Is a Cart Upsell? | BRIX AI',
        'seo_description' => 'A cart upsell shows shoppers more products they may want before they pay. Learn what to suggest and how to keep it helpful.',
        'body' => <<<HTML
<p>In BRIX AI, an upsell is when you show shoppers more products that they may want to add to their order. A cart upsell does this inside the cart, before shoppers pay.</p>
<h2>Why the cart</h2>
<p>By the time a shopper opens the cart, they have already decided to buy. They are no longer browsing, they are checking what they have. That makes it a calm moment to suggest one more useful item. If it fits, they can add it right away without going back to search.</p>
<h2>What to suggest</h2>
<ul>
<li><strong>Something that completes the order,</strong> like a case for the phone or a cream for the serum.</li>
<li><strong>Something small.</strong> An item that costs less than what is already in the cart is an easy yes.</li>
<li><strong>Something they use often,</strong> like a refill or a second pack of an item that runs out.</li>
</ul>
<h2>Keep it helpful</h2>
<p>An upsell should feel like advice from a good shop assistant. Show one or two items that match the cart, not a long list. Use clear photos and prices, and let shoppers skip it easily.</p>
<h2>Cart upsell in BRIX AI</h2>
<p>AI Cart Upsell is on every plan, including Free. It works alongside Frequently Bought Together, which shows matching items on product pages and cart pages. BRIX AI takes no commission on your sales.</p>
<p>Upsells help you show more products to shoppers. Sales depend on your products, prices and offers.</p>
HTML,
    ],
    [
        'type' => 'blog',
        'slug' => 'frequently-bought-together-explained',
        'title' => 'Frequently Bought Together, Explained',
        'excerpt' => 'Frequently Bought Together shows matching items on product and cart pages, so shoppers can quickly see what goes well together.',
        'category' => 'Upsells',
        'tags' => ['FBT', 'Upsells', 'Product pages'],
        'author' => $team,
        'status' => 'draft',
        'featured' => false,
        'published_at' => '2026-11-24 09:00:00',
        'cover' => null,
        'cover_objects' => [['hoodie', '#6FAE8C'], ['beanie', '#DDA45A'], ['mug', '#4A4E6A']],
        'cover_theme' => 'lilac',
        'seo_title' => 'Frequently Bought Together, Explained | BRIX AI',
        'seo_description' => 'Frequently Bought Together shows matching items on product and cart pages. See how it differs from upsells, bundles and packs.',
        'body' => <<<HTML
<p>Frequently Bought Together, often shortened to FBT, shows matching items next to the product a shopper is looking at. Shoppers can quickly see what goes well together and add it in one step.</p>
<h2>Where it shows</h2>
<p>In BRIX AI, matching items show on product pages and cart pages. On a product page, FBT helps shoppers plan the full order before they add anything. In the cart, it reminds them of a match they might have missed.</p>
<h2>How FBT differs from upsells, bundles and packs</h2>
<div class="table-wrap"><table>
<thead><tr><th scope="col">Feature</th><th scope="col">What it does</th><th scope="col">Plan</th></tr></thead>
<tbody>
<tr><td>Frequently Bought Together</td><td>Shows items that match the product</td><td>Every plan</td></tr>
<tr><td>Cart upsell</td><td>Shows more products in the cart before shoppers pay</td><td>Every plan</td></tr>
<tr><td>Bundles</td><td>Shoppers build their own combo from different collections</td><td>Lite and Starter</td></tr>
<tr><td>Packs</td><td>A better price when shoppers buy more of one item</td><td>Starter</td></tr>
</tbody>
</table></div>
<h2>Picking good matches</h2>
<ul>
<li>Pair items that are used together, like a hoodie and a beanie.</li>
<li>Keep the group small. Two or three items are easier to take in than six.</li>
<li>Check your matches now and then, especially when you add new products.</li>
</ul>
<h2>Getting started</h2>
<p>AI Based FBT for product and cart pages is part of the Free plan, which covers up to 50 orders per month with no credit card needed.</p>
HTML,
    ],
    [
        'type' => 'guides',
        'slug' => 'how-to-choose-a-brix-ai-plan',
        'title' => 'How to Choose the Right BRIX AI Plan',
        'excerpt' => 'Free, Lite or Starter? Use your monthly orders and the features you want to sell to pick a plan in four steps.',
        'category' => 'Pricing',
        'tags' => ['Pricing', 'Plans', 'Getting started'],
        'author' => $team,
        'status' => 'draft',
        'featured' => true,
        'published_at' => '2026-11-29 09:00:00',
        'cover' => null,
        'cover_objects' => [['box', '#8F6BE8'], ['pouch', '#F08A6B'], ['pouch', '#7CCFB8']],
        'cover_theme' => 'violet',
        'seo_title' => 'How to Choose a BRIX AI Plan | BRIX AI',
        'seo_description' => 'Compare the Free, Lite and Starter plans by monthly orders, features and AI credits, and pick the one that fits your store.',
        'body' => <<<HTML
<p>BRIX AI has three plans. Two questions decide which one fits: how many orders you get a month, and whether you want bundles or packs.</p>
<h2>Step 1: Check your monthly orders</h2>
<ul>
<li><strong>Free:</strong> up to 50 orders per month.</li>
<li><strong>Lite:</strong> 51 to 250 orders per month.</li>
<li><strong>Starter:</strong> 251 to 500 orders per month.</li>
</ul>
<h2>Step 2: Decide what you want to sell</h2>
<p>Every plan includes AI Cart Upsell and AI Based FBT for product and cart pages, with zero commissions and no extra charges.</p>
<ul>
<li>Want <strong>bundles</strong>, where shoppers make their own combo? Pick Lite or Starter.</li>
<li>Want <strong>packs</strong>, with a better price when shoppers buy more? Pick Starter.</li>
</ul>
<h2>Step 3: Count your AI credits</h2>
<p>AI prompt based feature updates use credits: 10 on Free, 20 on Lite and 30 on Starter.</p>
<h2>Step 4: Choose monthly or yearly</h2>
<p>Lite is $9 a month or $90 billed yearly. Starter is $29 a month or $290 billed yearly. The Free plan needs no credit card.</p>
<h2>About the watermark</h2>
<p>The Free plan shows a “Powered by BRIX” watermark. Lite and Starter remove it.</p>
<h2>Still not sure?</h2>
<p>Start on Free with Cart Upsell and Frequently Bought Together. Add bundles and packs when you are ready.</p>
HTML,
    ],
];
