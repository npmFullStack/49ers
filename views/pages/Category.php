<?php
$title = 'Manage Categories — 49ers';

// Sample data — swap for database results later.
// "items" is how many menu items currently use the category.
$categories = [
    ['id' => 'meals',      'name' => 'Meals',      'items' => 2],
    ['id' => 'drinks',     'name' => 'Drinks',     'items' => 2],
    ['id' => 'milkshakes', 'name' => 'Milkshakes', 'items' => 2],
    ['id' => 'combos',     'name' => 'Combos',     'items' => 2],
];

$formAction = '/menu-items/categories';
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

    <!-- Add new category -->
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Add new category</h2>
        </div>
        <div class="card-body">
            <form id="categoryAddForm" method="post" action="<?= htmlspecialchars($formAction) ?>" novalidate>
                <input type="hidden" name="action" value="create">

                <div class="form-group">
                    <label class="form-label" for="newCategoryName">Category Name</label>
                    <div class="row row--top gap-sm stack-sm">
                        <div class="input-wrap grow">
                            <i class="fa-solid fa-tag input-icon"></i>
                            <input class="form-input" type="text" id="newCategoryName" name="name"
                                   maxlength="30" placeholder="e.g. Desserts" autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-plus"></i> Add Category
                        </button>
                    </div>
                    <p class="form-error" data-error-for="newCategoryName"></p>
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
                    $id    = htmlspecialchars($category['id']);
                    $name  = htmlspecialchars($category['name']);
                    $count = (int) $category['items'];
                ?>
                    <li class="list-row" data-name="<?= $name ?>" data-mode="view">

                        <!-- View -->
                        <div class="list-item" data-pane="view">
                            <div class="stack gap-0 grow">
                                <span class="fw-semibold break-words"><?= $name ?></span>
                                <span class="text-muted text-sm"><?= $count ?> <?= $count === 1 ? 'item' : 'items' ?></span>
                            </div>
                            <div class="row gap-xs shrink-0">
                                <button type="button" class="icon-btn" data-action="edit"
                                        aria-label="Edit <?= $name ?>">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" class="icon-btn icon-btn--danger" data-action="delete"
                                        aria-label="Delete <?= $name ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Edit -->
                        <form class="list-item row--wrap" data-pane="edit" method="post" action="<?= htmlspecialchars($formAction) ?>" hidden novalidate>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <div class="grow grow-full-sm">
                                <input class="form-input form-input--plain" type="text" name="name"
                                       id="categoryName-<?= $id ?>" value="<?= $name ?>" maxlength="30"
                                       autocomplete="off" aria-label="Category name">
                                <p class="form-error mt-xs" data-error-for="categoryName-<?= $id ?>"></p>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Save</button>
                            <button type="button" class="btn btn-outline btn-sm" data-action="cancel">Cancel</button>
                        </form>

                        <!-- Delete confirmation -->
                        <form class="list-item row--wrap" data-pane="delete" method="post" action="<?= htmlspecialchars($formAction) ?>" hidden>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <p class="grow grow--wide">
                                Delete <strong><?= $name ?></strong>? This can't be undone.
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