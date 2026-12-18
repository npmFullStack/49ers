<?php
/**
 * Customer kiosk: browse menu, build a cart, checkout, and track the order.
 * Lives at /order. Requires a signed-in customer (MainLayout).
 */

$menuModel  = new MenuItem();
$orderModel = new Order();

$menuItems = $menuModel->available();

// Categories that actually have available items
$categories = [];
foreach ($menuItems as $item) {
    $categories[(int) $item['category_id']] = (string) $item['category_name'];
}

// Active order for the live status banner
$userId      = auth()->id();
$activeOrder = $userId !== null ? $orderModel->activeForUser($userId) : null;

// Ticket number shown to the customer: padded order id (5 digits)
function order_ticket(int $orderId): string
{
    return str_pad((string) $orderId, 5, '0', STR_PAD_LEFT);
}

$title = 'Order — 49ers';
?>

<!-- Live status banner (shown when the user has an active order) -->
<?php if ($activeOrder): ?>
    <section class="card card--lg mb-xl" id="activeOrderBanner">
        <div class="card-body row row--between row--wrap gap-md">
            <div class="row gap-md">
                <span class="thumb">
                    <i class="fa-solid fa-fire-burner"></i>
                </span>
                <div>
                    <p class="text-muted text-sm">Your order</p>
                    <p class="num">#<?= order_ticket((int) $activeOrder['id']) ?></p>
                </div>
            </div>
            <div class="row gap-md">
                <span class="badge badge--<?= e($activeOrder['status']) ?> badge--lg">
                    <?= e(ucfirst($activeOrder['status'])) ?>
                </span>
                <span class="price">₱<?= number_format((float) $activeOrder['total_amount'], 2) ?></span>
            </div>
        </div>
    </section>
<?php endif; ?>

<div class="page-header">
    <div>
        <h1 class="title">Order</h1>
        <p class="text-muted">Pick your favorites and check out when you're ready.</p>
    </div>
</div>

<div class="row row--top row--wrap gap-lg" style="align-items: flex-start;">

    <!-- Menu (left) -->
    <div class="grow" style="min-width: 320px;">

        <!-- Category filter -->
        <div class="row row--wrap gap-sm mb-lg" role="tablist" aria-label="Menu categories">
            <button type="button" class="chip active" data-category="all" role="tab" aria-selected="true">All</button>
            <?php foreach ($categories as $categoryId => $categoryName): ?>
                <button type="button" class="chip"
                        data-category="<?= e((string) $categoryId) ?>"
                        role="tab" aria-selected="false">
                    <?= e($categoryName) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Menu grid -->
        <div class="grid grid--cards" id="orderMenuGrid">
            <?php if (!$menuItems): ?>
                <p class="empty-state">No items are available right now. Check back soon.</p>
            <?php endif; ?>

            <?php foreach ($menuItems as $item): ?>
                <article class="card card--hover" data-category="<?= e((string) $item['category_id']) ?>">
                    <div class="card-media">
                        <img src="/assets/images/<?= e($item['image'] ?? 'sample1.png') ?>"
                             alt="<?= e($item['item_name']) ?>" loading="lazy"
                             onerror="this.style.visibility='hidden'">
                    </div>
                    <div class="card-body stack gap-xs">
                        <h3 class="card-title"><?= e($item['item_name']) ?></h3>
                        <p class="price mb-sm">₱<?= number_format((float) $item['price'], 2) ?></p>
                        <button type="button" class="btn btn-primary btn-block"
                                data-add-to-cart
                                data-id="<?= (int) $item['id'] ?>"
                                data-name="<?= e($item['item_name']) ?>"
                                data-price="<?= (float) $item['price'] ?>">
                            <i class="fa-solid fa-cart-plus"></i> Add to Cart
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Cart (right) -->
    <aside class="card card--lg mw-xs shrink-0" style="width: 360px;" id="cartPanel">
        <div class="card-header">
            <h2 class="card-title"><i class="fa-solid fa-cart-shopping"></i> Your Cart</h2>
            <span class="text-muted text-sm" id="cartCount">0 items</span>
        </div>

        <div class="card-body stack gap-sm" id="cartItems">
            <p class="empty-state" id="cartEmpty">Your cart is empty. Add something from the menu.</p>
        </div>

        <div class="card-body stack gap-md" style="border-top: 1px solid var(--color-border);">
            <!-- Order type -->
            <div class="form-group">
                <label class="form-label" for="orderType">Order type</label>
                <select class="form-select" id="orderType" name="order_type">
                    <option value="dine_in">Dine in</option>
                    <option value="takeout">Take out</option>
                </select>
            </div>

            <div class="row row--between">
                <span class="fw-semibold">Total</span>
                <span class="price" id="cartTotal">₱0.00</span>
            </div>

            <form method="post" action="/order/checkout" id="checkoutForm">
                <?= csrf_field() ?>
                <input type="hidden" name="cart" id="cartInput" value="">
                <input type="hidden" name="order_type" id="orderTypeInput" value="dine_in">
                <button type="submit" class="btn btn-primary btn-lg btn-block" id="checkoutBtn" disabled>
                    <i class="fa-solid fa-bag-shopping"></i> Checkout
                </button>
            </form>
        </div>
    </aside>
</div>

<script>
(function () {
    'use strict';

    var cart = {}; // { id: { name, price, qty } }

    var grid        = document.getElementById('orderMenuGrid');
    var cartItems   = document.getElementById('cartItems');
    var cartEmpty   = document.getElementById('cartEmpty');
    var cartCount   = document.getElementById('cartCount');
    var cartTotal   = document.getElementById('cartTotal');
    var cartInput   = document.getElementById('cartInput');
    var checkoutBtn = document.getElementById('checkoutBtn');
    var orderType   = document.getElementById('orderType');
    var orderTypeInput = document.getElementById('orderTypeInput');

    function formatPeso(n) {
        return '₱' + n.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function renderCart() {
        var ids = Object.keys(cart);
        var total = 0;
        var count = 0;

        cartItems.querySelectorAll('.cart-row').forEach(function (el) { el.remove(); });

        if (!ids.length) {
            cartEmpty.hidden = false;
            cartCount.textContent = '0 items';
            cartTotal.textContent = formatPeso(0);
            cartInput.value = '';
            checkoutBtn.disabled = true;
            return;
        }

        cartEmpty.hidden = true;

        ids.forEach(function (id) {
            var item = cart[id];
            total += item.price * item.qty;
            count += item.qty;

            var row = document.createElement('div');
            row.className = 'cart-row row row--between gap-sm';
            row.style.padding = '0.5rem 0';
            row.innerHTML =
                '<div class="grow"><span class="fw-semibold">' + item.name + '</span>' +
                '<div class="text-muted text-sm">' + formatPeso(item.price) + ' each</div></div>' +
                '<div class="row gap-xs shrink-0">' +
                    '<button type="button" class="icon-btn" data-dec="' + id + '" aria-label="Decrease">' +
                        '<i class="fa-solid fa-minus"></i></button>' +
                    '<span class="fw-semibold" style="min-width: 1.5rem; text-align: center;">' + item.qty + '</span>' +
                    '<button type="button" class="icon-btn" data-inc="' + id + '" aria-label="Increase">' +
                        '<i class="fa-solid fa-plus"></i></button>' +
                '</div>';
            cartItems.appendChild(row);
        });

        cartCount.textContent = count + (count === 1 ? ' item' : ' items');
        cartTotal.textContent = formatPeso(total);

        var payload = ids.map(function (id) {
            return { id: parseInt(id, 10), qty: cart[id].qty };
        });
        cartInput.value = JSON.stringify(payload);
        checkoutBtn.disabled = false;
    }

    function addToCart(id, name, price) {
        if (cart[id]) cart[id].qty++;
        else cart[id] = { name: name, price: price, qty: 1 };
        renderCart();
    }

    // Category filter
    document.querySelectorAll('.chip[data-category]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var cat = btn.dataset.category;
            document.querySelectorAll('.chip[data-category]').forEach(function (b) {
                var active = b === btn;
                b.classList.toggle('active', active);
                b.setAttribute('aria-selected', String(active));
            });
            grid.querySelectorAll('[data-category]').forEach(function (card) {
                card.hidden = cat !== 'all' && card.dataset.category !== cat;
            });
        });
    });

    // Add to cart
    grid.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-add-to-cart]');
        if (!btn) return;
        addToCart(btn.dataset.id, btn.dataset.name, parseFloat(btn.dataset.price));
        btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
        setTimeout(function () {
            btn.innerHTML = '<i class="fa-solid fa-cart-plus"></i> Add to Cart';
        }, 900);
    });

    // Cart +/- buttons
    cartItems.addEventListener('click', function (e) {
        var inc = e.target.closest('[data-inc]');
        var dec = e.target.closest('[data-dec]');
        if (inc) {
            cart[inc.dataset.inc].qty++;
        } else if (dec) {
            var id = dec.dataset.dec;
            cart[id].qty--;
            if (cart[id].qty <= 0) delete cart[id];
        } else {
            return;
        }
        renderCart();
    });

    // Keep the order type hidden input in sync
    orderType.addEventListener('change', function () {
        orderTypeInput.value = orderType.value;
    });

    renderCart();
})();
</script>