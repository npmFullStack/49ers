<?php
// Menu data — swap for database results later.
$categories = [
    'all'        => 'All',
    'meals'      => 'Meals',
    'drinks'     => 'Drinks',
    'milkshakes' => 'Milkshakes',
    'combos'     => 'Combos',
];

$menuItems = [
    ['name' => 'Classic Burger',     'price' => 89,  'category' => 'meals',      'image' => 'sample1.png'],
    ['name' => 'Chicken Rice Bowl',  'price' => 99,  'category' => 'meals',      'image' => 'sample2.png'],
    ['name' => 'Iced Coffee',        'price' => 65,  'category' => 'drinks',     'image' => 'sample1.png'],
    ['name' => 'Lemon Iced Tea',     'price' => 55,  'category' => 'drinks',     'image' => 'sample2.png'],
    ['name' => 'Chocolate Milkshake','price' => 120, 'category' => 'milkshakes', 'image' => 'sample1.png'],
    ['name' => 'Strawberry Milkshake','price' => 120,'category' => 'milkshakes', 'image' => 'sample2.png'],
    ['name' => 'Burger Combo',       'price' => 149, 'category' => 'combos',     'image' => 'sample1.png'],
    ['name' => 'Chicken Combo',      'price' => 159, 'category' => 'combos',     'image' => 'sample2.png'],
];
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container section row row--between row--wrap gap-2xl stack-sm center-sm">
        <div class="split-col">
            <span class="badge badge--primary badge--lg mb-md">
                <i class="fa-solid fa-utensils"></i> Order from your phone
            </span>
            <h1 class="title title--xl mb-md">Welcome to 49ers</h1>
            <p class="lead mb-xl">Create your account to order food on your phone.</p>
            <a href="/signup" class="btn btn-primary btn-lg hero-btn">
                <i class="fa-solid fa-user-plus"></i> Create Account
            </a>
        </div>

        <div class="hero-board card card--lg card-body card-body--xl text-center">
            <div class="row row--center gap-sm mb-md">
                <span class="board-dot"></span>
                <span class="label-caps">Now Serving</span>
            </div>

            <div class="stack stack--center gap-xs py-md">
                <span class="label-caps">Ticket</span>
                <span class="num num--xl" id="nowServingNumber">00000</span>
            </div>

            <div class="divider"></div>

            <div class="row row--between py-sm">
                <span class="row gap-sm text-muted text-sm">
                    <i class="fa-solid fa-fire-burner text-primary"></i> Preparing
                </span>
                <span class="num" id="preparingNumber">00000</span>
            </div>
        </div>
    </div>
</section>

<!-- Menu Section -->
<section class="section section--soft" id="menu">
    <div class="container">
        <div class="text-center mb-xl">
            <h2 class="title title--lg">Our Menu</h2>
            <p class="text-muted">Pick your favorites and start your order.</p>
        </div>

        <div class="row row--wrap row--center gap-sm mb-2xl" role="tablist" aria-label="Menu categories">
            <?php foreach ($categories as $key => $label): ?>
                <button type="button"
                        class="chip<?= $key === 'all' ? ' active' : '' ?>"
                        data-category="<?= htmlspecialchars($key) ?>"
                        role="tab"
                        aria-selected="<?= $key === 'all' ? 'true' : 'false' ?>">
                    <?= htmlspecialchars($label) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="grid grid--cards" id="menuGrid">
            <?php foreach ($menuItems as $item): ?>
                <article class="card card--hover" data-category="<?= htmlspecialchars($item['category']) ?>">
                    <div class="card-media">
                        <img src="/assets/images/<?= htmlspecialchars($item['image']) ?>"
                             alt="<?= htmlspecialchars($item['name']) ?>"
                             loading="lazy">
                    </div>
                    <div class="card-body stack gap-xs">
                        <h3 class="card-title"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="price mb-sm">₱<?= number_format($item['price'], 2) ?></p>
                        <button type="button"
                                class="btn btn-primary btn-block"
                                data-item-name="<?= htmlspecialchars($item['name']) ?>">
                            <i class="fa-solid fa-plus"></i> Add to Order
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Meet Our Developer Section -->
<section class="section section--white">
    <div class="container row row--wrap row--center gap-2xl stack-sm-reverse center-sm">
        <div class="split-col">
            <h2 class="title title--lg mb-md">Meet Our Developer</h2>
            <p class="lead mb-md">
                Hi, I'm Jihyo Patlunag, the developer behind 49ers.
                I built this platform with a focus on simplicity, performance, and a seamless user experience.
            </p>
            <p class="lead">
                Feel free to explore and reach out if you have any questions or feedback!
            </p>
        </div>
        <div class="split-col row row--center">
            <img class="photo" src="/assets/images/developer.png" alt="Jihyo Patlunag - Developer">
        </div>
    </div>
</section>

<?php
// Modal lives in views/components/Modal.php
$modalFile = is_file(__DIR__ . '/components/Modal.php')
    ? __DIR__ . '/components/Modal.php'
    : dirname(__DIR__) . '/components/Modal.php';
include $modalFile;
?>