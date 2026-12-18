<?php
$title = 'Dashboard — 49ers';

// Sample data — swap for database results later.
$stats = [
    ['label' => 'Orders today',  'value' => '48',        'icon' => 'fa-receipt'],
    ['label' => 'Sales today',   'value' => '₱6,240.00', 'icon' => 'fa-peso-sign'],
    ['label' => 'Pending',       'value' => '7',         'icon' => 'fa-fire-burner'],
    ['label' => 'Menu items',    'value' => '8',         'icon' => 'fa-burger'],
];

$recentOrders = [
    ['id' => '10482', 'customer' => 'Juan Dela Cruz', 'items' => 3, 'total' => 238,  'status' => 'preparing'],
    ['id' => '10481', 'customer' => 'Maria Santos',   'items' => 2, 'total' => 185,  'status' => 'ready'],
    ['id' => '10480', 'customer' => 'Pedro Reyes',    'items' => 1, 'total' => 120,  'status' => 'completed'],
    ['id' => '10479', 'customer' => 'Ana Lopez',      'items' => 4, 'total' => 412,  'status' => 'completed'],
    ['id' => '10478', 'customer' => 'Carlo Mendoza',  'items' => 2, 'total' => 154,  'status' => 'cancelled'],
];
?>

<div class="page-header">
    <div>
        <h1 class="title">Dashboard</h1>
        <p class="text-muted">Here's what's happening at 49ers today.</p>
    </div>
</div>

<div class="grid grid--stats mb-xl">
    <?php foreach ($stats as $stat): ?>
        <article class="card card-body row">
            <span class="thumb"><i class="fa-solid <?= htmlspecialchars($stat['icon']) ?>"></i></span>
            <div>
                <p class="text-muted text-sm"><?= htmlspecialchars($stat['label']) ?></p>
                <p class="num"><?= htmlspecialchars($stat['value']) ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Recent orders</h2>
        <a href="/orders" class="btn btn-outline btn-sm">View all orders</a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td data-label="Order">#<?= htmlspecialchars($order['id']) ?></td>
                        <td data-label="Customer"><?= htmlspecialchars($order['customer']) ?></td>
                        <td data-label="Items"><?= (int) $order['items'] ?></td>
                        <td data-label="Total">₱<?= number_format($order['total'], 2) ?></td>
                        <td data-label="Status">
                            <span class="badge badge--<?= htmlspecialchars($order['status']) ?>">
                                <?= htmlspecialchars(ucfirst($order['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>