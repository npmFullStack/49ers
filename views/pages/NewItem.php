<?php
require_once __DIR__ . '/../components/Select.php';

$title = 'Add Item — 49ers';

$categoryModel = new Category();
$menuItemModel = new MenuItem();

$formAction = '/menu-items/new';

// Categories as [id => name] for the dropdown
$categories = [];
foreach ($categoryModel->all() as $category) {
    $categories[(int) $category['id']] = (string) $category['name'];
}

/* ---------------------------------------------------------
   Handle POST: create a menu item + upload the image
   --------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        flash_set('error', 'Your session expired. Please try again.');
        redirect($formAction);
    }

    $name       = trim((string) ($_POST['name'] ?? ''));
    $categoryId = (int) ($_POST['category'] ?? 0);
    $priceRaw   = trim((string) ($_POST['price'] ?? ''));
    $errors     = [];
    $old        = ['name' => $name, 'category' => (string) $categoryId, 'price' => $priceRaw];

    // Name
    if ($name === '') {
        $errors['itemName'] = 'Item name is required.';
    } elseif (mb_strlen($name) > 60) {
        $errors['itemName'] = 'Item name must be 60 characters or fewer.';
    }

    // Category
    if ($categoryId <= 0 || !array_key_exists($categoryId, $categories)) {
        $errors['itemCategory'] = 'Select a category.';
    }

    // Price
    if ($priceRaw === '') {
        $errors['itemPrice'] = 'Price is required.';
    } elseif (!is_numeric($priceRaw) || (float) $priceRaw <= 0) {
        $errors['itemPrice'] = 'Enter a price greater than 0.';
    } elseif (round((float) $priceRaw, 2) != (float) $priceRaw) {
        $errors['itemPrice'] = 'Price can have at most 2 decimal places.';
    }

    // Image (required)
    $imageName = null;
    $file      = $_FILES['image'] ?? null;

    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors['itemImage'] = 'Choose an image for this item.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['itemImage'] = 'The image could not be uploaded. Please try again.';
    } else {
        $allowedTypes = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
        $mime         = mime_content_type($file['tmp_name']) ?: '';
        $maxBytes     = 2 * 1024 * 1024;

        if (!isset($allowedTypes[$mime])) {
            $errors['itemImage'] = 'Use a PNG, JPG or WebP image.';
        } elseif ($file['size'] > $maxBytes) {
            $errors['itemImage'] = 'Image must be 2 MB or smaller.';
        } else {
            // Build a safe, unique file name
            $extension = $allowedTypes[$mime];
            $base      = preg_replace('/[^a-z0-9]+/', '-', strtolower($name));
            $base      = trim($base, '-') ?: 'item';
            $imageName = $base . '-' . bin2hex(random_bytes(4)) . '.' . $extension;

            $uploadDir = BASE_PATH . '/assets/images';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
                $errors['itemImage'] = 'The image folder could not be created.';
                $imageName = null;
            } elseif (!is_writable($uploadDir)) {
                $errors['itemImage'] = 'The image folder is not writable.';
                $imageName = null;
            } elseif (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $imageName)) {
                $errors['itemImage'] = 'The image could not be saved. Please try again.';
                $imageName = null;
            }
        }
    }

    if ($errors) {
        flash_set('errors', $errors);
        flash_set('old', $old);
        redirect($formAction);
    }

    $menuItemModel->create([
        'item_name'    => $name,
        'category_id'  => $categoryId,
        'description'  => null,
        'price'        => number_format((float) $priceRaw, 2, '.', ''),
        'image'        => $imageName,
        'is_available' => 1,
    ]);

    flash_set('success', 'Menu item "' . $name . '" was added.');
    redirect('/menu-items');
}

/* ---------------------------------------------------------
   Prefill values (from a failed submit, if any)
   --------------------------------------------------------- */
$oldName     = old('name');
$oldCategory = old('category');
$oldPrice    = old('price');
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

<?php if ($msg = flash_get('error')): ?>
    <div class="alert alert-danger" role="alert">
        <i class="fa-solid fa-circle-exclamation"></i> <?= e($msg) ?>
    </div>
<?php endif; ?>

<section class="card mw-md">
    <form class="card-body card-body--xl stack gap-lg" id="itemForm" method="post"
          action="<?= e($formAction) ?>" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>

        <!-- Image -->
        <div class="form-group">
            <label class="form-label" for="itemImage">Image</label>
            <div class="upload">
                <input class="upload-input<?= error('itemImage') ? ' is-invalid' : '' ?>"
                       type="file" id="itemImage" name="image"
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
            <p class="form-error" data-error-for="itemImage"><?= e(error('itemImage')) ?></p>
        </div>

        <!-- Item name -->
        <div class="form-group">
            <label class="form-label" for="itemName">Item Name</label>
            <div class="input-wrap">
                <i class="fa-solid fa-utensils input-icon"></i>
                <input class="form-input<?= error('itemName') ? ' is-invalid' : '' ?>"
                       type="text" id="itemName" name="name"
                       value="<?= e($oldName) ?>"
                       maxlength="60" placeholder="e.g. Classic Burger" autocomplete="off"
                       data-validate data-label="Item name">
            </div>
            <p class="form-error" data-error-for="itemName"><?= e(error('itemName')) ?></p>
        </div>

        <div class="form-row">
            <!-- Category -->
            <div class="form-group">
                <label class="form-label" for="itemCategoryTrigger">Category</label>
                <?php renderSelect([
                    'id'          => 'itemCategory',
                    'name'        => 'category',
                    'options'     => $categories,
                    'value'       => $oldCategory,
                    'placeholder' => 'Select category',
                    'attrs'       => [
                        'data-validate'         => '',
                        'data-label'            => 'Category',
                        'data-required-message' => 'Select a category.',
                    ],
                ]); ?>
                <p class="form-error" data-error-for="itemCategory"><?= e(error('itemCategory')) ?></p>
            </div>

            <!-- Price -->
            <div class="form-group">
                <label class="form-label" for="itemPrice">Price</label>
                <div class="input-wrap">
                    <span class="input-icon input-icon--text" aria-hidden="true">₱</span>
                    <input class="form-input<?= error('itemPrice') ? ' is-invalid' : '' ?>"
                           type="number" id="itemPrice" name="price"
                           value="<?= e($oldPrice) ?>"
                           min="0" step="0.01" inputmode="decimal" placeholder="0.00"
                           data-validate data-label="Price">
                </div>
                <p class="form-error" data-error-for="itemPrice"><?= e(error('itemPrice')) ?></p>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-check"></i> Save Item
            </button>
        </div>
    </form>
</section>