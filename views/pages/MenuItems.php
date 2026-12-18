<?php
require_once __DIR__ . '/../components/Select.php';

$title = 'Menu Items — 49ers';

$categories = [
    'meals'      => 'Meals',
    'drinks'     => 'Drinks',
    'milkshakes' => 'Milkshakes',
    'combos'     => 'Combos',
];

// Sample data — swap for database results later.
$menuItems = [
    ['name' => 'Classic Burger',      'price' => 89,  'category' => 'meals',      'image' => 'sample1.png', 'available' => true],
    ['name' => 'Chicken Rice Bowl',   'price' => 99,  'category' => 'meals',      'image' => 'sample2.png', 'available' => true],
    ['name' => 'Iced Coffee',         'price' => 65,  'category' => 'drinks',     'image' => 'sample1.png', 'available' => true],
    ['name' => 'Lemon Iced Tea',      'price' => 55,  'category' => 'drinks',     'image' => 'sample2.png', 'available' => false],
    ['name' => 'Chocolate Milkshake', 'price' => 120, 'category' => 'milkshakes', 'image' => 'sample1.png', 'available' => true],
    ['name' => 'Strawberry Milkshake','price' => 120, 'category' => 'milkshakes', 'image' => 'sample2.png', 'available' => true],
    ['name' => 'Burger Combo',        'price' => 149, 'category' => 'combos',     'image' => 'sample1.png', 'available' => true],
    ['name' => 'Chicken Combo',       'price' => 159, 'category' => 'combos',     'image' => 'sample2.png', 'available' => false],
];
?>

<div class="page-header">
    <div>
        <h1 class="title">Menu Items</h1>
        <p class="text-muted">Manage what customers can order.</p>
    </div>
    <div class="row row--wrap gap-sm">
        <a href="/menu-items/categories" class="btn btn-outline">
            <i class="fa-solid fa-tags"></i> Manage Categories
        </a>
        <a href="/menu-items/new" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add Item
        </a>
    </div>
</div>

<section class="card">
    <div class="card-header">
        <div class="input-wrap grow grow--wide">
            <i class="fa-solid fa-magnifying-glass input-icon"></i>
            <input class="form-input" type="search" id="menuItemSearch"
                   placeholder="Search menu items" aria-label="Search menu items">
        </div>

        <?php renderSelect([
            'id'      => 'menuItemCategory',
            'name'    => 'category',
            'label'   => 'Filter by category',
            'options' => ['all' => 'All categories'] + $categories,
            'value'   => 'all',
        ]); ?>
    </div>

    <div class="table-wrap">
        <table class="data-table" id="menuItemsTable">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th class="col-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menuItems as $item): ?>
                    <tr data-name="<?= htmlspecialchars(strtolower($item['name'])) ?>"
                        data-category="<?= htmlspecialchars($item['category']) ?>">
                        <td data-label="Item">
                            <div class="row">
                                <img class="thumb"
                                     src="/assets/images/<?= htmlspecialchars($item['image']) ?>"
                                     alt="" loading="lazy">
                                <span class="fw-semibold"><?= htmlspecialchars($item['name']) ?></span>
                            </div>
                        </td>
                        <td data-label="Category"><?= htmlspecialchars($categories[$item['category']] ?? ucfirst($item['category'])) ?></td>
                        <td data-label="Price">₱<?= number_format($item['price'], 2) ?></td>
                        <td data-label="Status">
                            <span class="badge badge--<?= $item['available'] ? 'completed' : 'cancelled' ?>">
                                <?= $item['available'] ? 'Available' : 'Sold out' ?>
                            </span>
                        </td>
                        <td data-label="Actions" class="col-actions">
                            <button type="button" class="icon-btn" aria-label="Edit <?= htmlspecialchars($item['name']) ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button type="button" class="icon-btn icon-btn--danger" aria-label="Delete <?= htmlspecialchars($item['name']) ?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p class="empty-state" id="menuItemsEmpty" hidden>
        No menu items match your search. Try a different name or category.
    </p>
</section>