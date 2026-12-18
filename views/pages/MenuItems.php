<?php
require_once __DIR__ . '/../components/Select.php';

$title = 'Menu Items — 49ers';

$menuItemModel = new MenuItem();
$categoryModel = new Category();

// Categories as [id => name] for the filter dropdown
$categories = [];
foreach ($categoryModel->all() as $category) {
    $categories[(int) $category['id']] = (string) $category['name'];
}

// All menu items joined with their category name
$menuItems = $menuItemModel->all();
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

<?php if ($msg = flash_get('success')): ?>
    <div class="alert alert-success" role="status">
        <i class="fa-solid fa-circle-check"></i> <?= e($msg) ?>
    </div>
<?php endif; ?>

<?php if ($msg = flash_get('error')): ?>
    <div class="alert alert-danger" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?>
    </div>
<?php endif; ?>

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
                <?php if (!$menuItems): ?>
                    <tr>
                        <td colspan="5" class="empty-state">No menu items yet. Add your first item above.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($menuItems as $item):
                    $id          = (int) $item['id'];
                    $name        = (string) $item['item_name'];
                    $categoryId  = (int) $item['category_id'];
                    $categoryName = (string) $item['category_name'];
                    $image       = (string) ($item['image'] ?? '');
                    $available   = (bool) $item['is_available'];
                ?>
                    <tr data-name="<?= e(strtolower($name)) ?>"
                        data-category="<?= e((string) $categoryId) ?>">
                        <td data-label="Item">
                            <div class="row">
                                <img class="thumb"
                                     src="/assets/images/<?= e($image) ?>"
                                     alt="" loading="lazy"
                                     onerror="this.style.visibility='hidden'">
                                <span class="fw-semibold"><?= e($name) ?></span>
                            </div>
                        </td>
                        <td data-label="Category"><?= e($categoryName) ?></td>
                        <td data-label="Price">₱<?= number_format((float) $item['price'], 2) ?></td>
                        <td data-label="Status">
                            <span class="badge badge--<?= $available ? 'completed' : 'cancelled' ?>">
                                <?= $available ? 'Available' : 'Sold out' ?>
                            </span>
                        </td>
                        <td data-label="Actions" class="col-actions">
                            <button type="button" class="icon-btn"
                                    aria-label="Edit <?= e($name) ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <button type="button" class="icon-btn icon-btn--danger"
                                    aria-label="Delete <?= e($name) ?>">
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