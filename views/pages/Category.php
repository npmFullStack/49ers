<?php
$title = 'Manage Categories — 49ers';

$categoryModel = new Category();
$formAction    = '/menu-items/categories';

/* ---------------------------------------------------------
   Handle POST actions: create / update / delete
   --------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf()) {
        flash_set('error', 'Your session expired. Please try again.');
        redirect($formAction);
    }

    $action = $_POST['action'] ?? '';

    /* ---- CREATE ---- */
    if ($action === 'create') {
        $name = trim((string) ($_POST['name'] ?? ''));

        if ($name === '') {
            flash_set('errors', ['newCategoryName' => 'Category name is required.']);
            flash_set('old', ['newCategoryName' => $name]);
            redirect($formAction);
        }
        if (mb_strlen($name) > 30) {
            flash_set('errors', ['newCategoryName' => 'Category name must be 30 characters or fewer.']);
            flash_set('old', ['newCategoryName' => $name]);
            redirect($formAction);
        }
        if ($categoryModel->nameExists($name)) {
            flash_set('errors', ['newCategoryName' => 'A category named "' . $name . '" already exists.']);
            flash_set('old', ['newCategoryName' => $name]);
            redirect($formAction);
        }

        $categoryModel->create($name);
        flash_set('success', 'Category "' . $name . '" was added.');
        redirect($formAction);
    }

    /* ---- UPDATE ---- */
    if ($action === 'update') {
        $id   = (int) ($_POST['id'] ?? 0);
        $name = trim((string) ($_POST['name'] ?? ''));

        $category = $id > 0 ? $categoryModel->findById($id) : null;
        if (!$category) {
            flash_set('error', 'That category no longer exists.');
            redirect($formAction);
        }

        if ($name === '') {
            flash_set('errors', ['categoryName-' . $id => 'Category name is required.']);
            flash_set('old', ['categoryName-' . $id => $name]);
            redirect($formAction);
        }
        if (mb_strlen($name) > 30) {
            flash_set('errors', ['categoryName-' . $id => 'Category name must be 30 characters or fewer.']);
            flash_set('old', ['categoryName-' . $id => $name]);
            redirect($formAction);
        }
        if ($categoryModel->nameExists($name, $id)) {
            flash_set('errors', ['categoryName-' . $id => 'A category named "' . $name . '" already exists.']);
            flash_set('old', ['categoryName-' . $id => $name]);
            redirect($formAction);
        }

        $categoryModel->update($id, $name);
        flash_set('success', 'Category was updated.');
        redirect($formAction);
    }

    /* ---- DELETE ---- */
    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);

        $category = $id > 0 ? $categoryModel->findById($id) : null;
        if (!$category) {
            flash_set('error', 'That category no longer exists.');
            redirect($formAction);
        }

        // FK RESTRICT: refuse when menu items still reference this category.
        if ($categoryModel->itemCount($id) > 0) {
            flash_set('error', 'Cannot delete "' . $category['name'] . '" because it still has menu items.');
            redirect($formAction);
        }

        if ($categoryModel->delete($id)) {
            flash_set('success', 'Category "' . $category['name'] . '" was deleted.');
        } else {
            flash_set('error', 'Could not delete that category.');
        }
        redirect($formAction);
    }

    // Unknown action
    redirect($formAction);
}

/* ---------------------------------------------------------
   Load categories for display
   --------------------------------------------------------- */
$categories = $categoryModel->all();
$newName    = old('newCategoryName');
?>

<div class="page-header">
    <div>
        <a href="/menu-items" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Menu Items
        </a>
        <h1 class="title">Manage Categories</h1>
        <p class="text-muted">Group menu items so customers can find them.</p>
    </div>
</div>

<div class="stack gap-lg mw-lg">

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

    <!-- Add new category -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Add new category</h2>
        </div>
        <div class="card-body">
            <form id="categoryAddForm" method="post" action="<?= e($formAction) ?>" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">

                <div class="form-group">
                    <label class="form-label" for="newCategoryName">Category Name</label>
                    <div class="row row--top gap-sm stack-sm">
                        <div class="input-wrap grow">
                            <i class="fa-solid fa-tag input-icon"></i>
                            <input class="form-input<?= error('newCategoryName') ? ' is-invalid' : '' ?>"
                                   type="text" id="newCategoryName" name="name"
                                   value="<?= e($newName) ?>"
                                   maxlength="30" placeholder="e.g. Desserts" autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-plus"></i> Add Category
                        </button>
                    </div>
                    <p class="form-error" data-error-for="newCategoryName"><?= e(error('newCategoryName')) ?></p>
                </div>
            </form>
        </div>
    </section>

    <!-- Category list -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">All categories</h2>
            <span class="text-muted text-sm"><?= count($categories) ?> total</span>
        </div>

        <?php if (!$categories): ?>
            <p class="empty-state">No categories yet. Add your first one above.</p>
        <?php else: ?>
            <ul class="list" id="categoryList">
                <?php foreach ($categories as $category):
                    $id    = (int) $category['id'];
                    $name  = (string) $category['name'];
                    $count = (int) $category['item_count'];
                    $editError = error('categoryName-' . $id);
                    $editOld   = old('categoryName-' . $id);
                    $editValue = $editOld !== '' ? $editOld : $name;
                ?>
                    <li class="list-row" data-name="<?= e($name) ?>" data-mode="view">

                        <!-- View -->
                        <div class="list-item" data-pane="view">
                            <div class="stack gap-0 grow">
                                <span class="fw-semibold break-words"><?= e($name) ?></span>
                                <span class="text-muted text-sm"><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
                            </div>
                            <div class="row gap-xs shrink-0">
                                <button type="button" class="icon-btn" data-action="edit"
                                        aria-label="Edit <?= e($name) ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" class="icon-btn icon-btn--danger" data-action="delete"
                                        aria-label="Delete <?= e($name) ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Edit -->
                        <form class="list-item row--wrap" data-pane="edit" method="post"
                              action="<?= e($formAction) ?>" hidden novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <div class="grow grow-full-sm">
                                <input class="form-input form-input--plain<?= $editError ? ' is-invalid' : '' ?>"
                                       type="text" name="name"
                                       id="categoryName-<?= $id ?>" value="<?= e($editValue) ?>" maxlength="30"
                                       autocomplete="off" aria-label="Category name">
                                <p class="form-error mt-xs" data-error-for="categoryName-<?= $id ?>"><?= e($editError) ?></p>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            <button type="button" class="btn btn-outline btn-sm" data-action="cancel">Cancel</button>
                        </form>

                        <!-- Delete confirmation -->
                        <form class="list-item row--wrap" data-pane="delete" method="post"
                              action="<?= e($formAction) ?>" hidden>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <p class="grow grow--wide">
                                Delete <strong><?= e($name) ?></strong>? This can't be undone.
                            </p>
                            <button type="button" class="btn btn-outline btn-sm" data-action="cancel">Cancel</button>
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>