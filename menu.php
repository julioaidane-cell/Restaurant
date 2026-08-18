<?php
/**
 * Menu page.
 * Loads the full Vee Restaurant menu (categories, items and price variants)
 * from MySQL and renders a premium, filterable grid — searchable by item name,
 * description or category, with dietary/spice indicators and featured badges.
 * Filtering/search runs client-side over the rendered cards (no AJAX layer
 * exists in the app; public-page CSP forbids inline scripts, so all logic
 * lives in assets/js/menu.js).
 */

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/settings.php';

$page_title = 'Menu';
$page_meta  = ['description' => 'Explore the full ' . APP_NAME . ' menu — soups, starters, burgers, pizzas, local and international mains, desserts and drinks.'];
$headerActive = 'Menu';
$body_class  = 'page-menu';
$page_hero_title = 'Our Menu';
$page_hero_tag   = 'Made Fresh Daily';
$page_hero_sub   = 'Browse our dishes by category — fresh, local and full of flavour.';

$pdo = db();

$categories = $pdo->query(
    'SELECT id, name, description
       FROM menu_categories
      WHERE status = 1
      ORDER BY sort_order, id'
)->fetchAll();

$items = $pdo->query(
    "SELECT i.id, i.category_id, i.name, i.description, i.price, i.image,
            i.dietary_type, i.spice_level, i.is_featured, i.is_available,
            c.name AS category_name
       FROM menu_items i
       JOIN menu_categories c ON c.id = i.category_id
      WHERE i.status = 1
      ORDER BY c.sort_order, i.sort_order, i.id"
)->fetchAll();

$variantsByItem = [];
foreach ($pdo->query(
    'SELECT menu_item_id, variant_name, price
       FROM menu_item_variants
      ORDER BY menu_item_id, display_order, id'
)->fetchAll() as $v) {
    $variantsByItem[$v['menu_item_id']][] = $v;
}

// Attach variants and group items under their category, preserving order.
foreach ($items as &$item) {
    $item['variants'] = $variantsByItem[$item['id']] ?? [];
}
unset($item);

$itemsByCategory = [];
foreach ($items as $item) {
    $itemsByCategory[$item['category_id']][] = $item;
}

$page_assets = [
    'css' => [asset('css/menu.css')],
    'js'  => [asset('js/menu.js')],
];

require BASE_PATH . 'includes/header.php';

require BASE_PATH . 'includes/sections/page-hero.php';
require BASE_PATH . 'includes/sections/menu-display.php';

require BASE_PATH . 'includes/footer.php';
