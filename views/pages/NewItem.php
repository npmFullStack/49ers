<?php
require_once __DIR__ . '/../components/Select.php';

$title = 'Add Item — 49ers';

// Sample data — swap for database results later.
$categories = [
    'meals'      => 'Meals',
    'drinks'     => 'Drinks',
    'milkshakes' => 'Milkshakes',
    'combos'     => 'Combos',
];
?>

<div class="page-header">
    <div>
        <a href="/menu-items" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Menu Items
        </a>
        <h1 class="title">Add Item</h1>
        <p class="text-muted">Add a new item customers can order.</p>
    </div>
</div>

<section class="card mw-md">
    <form class="card-body card-body--xl stack gap-lg" id="itemForm" method="post" action="/menu-items/new"
          enctype="multipart/form-data" novalidate>

        <!-- Image -->
        <div class="form-group">
            <label class="form-label" for="itemImage">Image</label>
            <div class="upload">
                <input class="upload-input" type="file" id="itemImage" name="image"
                       accept="image/png,image/jpeg,image/webp"
                       data-validate data-label="Image">
                <img class="upload-preview" id="itemImagePreview" alt="Preview of the selected image" hidden>
                <div class="upload-empty">
                    <i class="fa-solid fa-image"></i>
                    <span class="upload-title">Choose a photo or drop it here</span>
                    <span class="upload-hint">PNG, JPG or WebP, up to 2 MB</span>
                </div>
                <span class="upload-change"><i class="fa-solid fa-camera"></i> Change photo</span>
            </div>
            <p class="form-error" data-error-for="itemImage"></p>
        </div>

        <!-- Item name -->
        <div class="form-group">
            <label class="form-label" for="itemName">Item Name</label>
            <div class="input-wrap">
                <i class="fa-solid fa-utensils input-icon"></i>
                <input class="form-input" type="text" id="itemName" name="name"
                       maxlength="60" placeholder="e.g. Classic Burger" autocomplete="off"
                       data-validate data-label="Item name">
            </div>
            <p class="form-error" data-error-for="itemName"></p>
        </div>

        <div class="form-row">
            <!-- Category -->
            <div class="form-group">
                <label class="form-label" for="itemCategoryTrigger">Category</label>
                <?php renderSelect([
                    'id'          => 'itemCategory',
                    'name'        => 'category',
                    'options'     => $categories,
                    'placeholder' => 'Select category',
                    'attrs'       => [
                        'data-validate'         => '',
                        'data-label'            => 'Category',
                        'data-required-message' => 'Select a category.',
                    ],
                ]); ?>
                <p class="form-error" data-error-for="itemCategory"></p>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label class="form-label" for="itemPrice">Price</label>
                <div class="input-wrap">
                    <span class="input-icon input-icon--text" aria-hidden="true">₱</span>
                    <input class="form-input" type="number" id="itemPrice" name="price"
                           min="0" step="0.01" inputmode="decimal" placeholder="0.00"
                           data-validate data-label="Price">
                </div>
                <p class="form-error" data-error-for="itemPrice"></p>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-check"></i> Save Item
            </button>
        </div>
    </form>
</section>