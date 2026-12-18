<?php
// Notification data — swap for database results later.
$notifications = $notifications ?? [
    ['icon' => 'fa-bag-shopping',  'title' => 'New order received',   'text' => 'Order #10482 is waiting to be prepared.', 'time' => '2 min ago',  'unread' => true],
    ['icon' => 'fa-circle-check',  'title' => 'Order ready',          'text' => 'Order #10479 is ready for pickup.',       'time' => '15 min ago', 'unread' => true],
    ['icon' => 'fa-burger',        'title' => 'Item sold out',        'text' => 'Classic Burger is marked unavailable.',   'time' => '1 hr ago',   'unread' => false],
];
?>
<!-- Notification dropdown (toggled by #notifToggle in MainLayout) -->
<div class="notif-menu" id="notifMenu" role="menu" aria-label="Notifications" hidden>
    <div class="notif-menu-header">
        <h2 class="notif-menu-title">Notifications</h2>
        <button type="button" class="notif-mark-read" id="notifMarkRead">Mark all as read</button>
    </div>

    <ul class="notif-list" id="notifList">
        <?php foreach ($notifications as $n): ?>
            <li class="notif-item<?= $n['unread'] ? ' unread' : '' ?>" role="menuitem">
                <span class="notif-item-icon">
                    <i class="fa-solid <?= htmlspecialchars($n['icon']) ?>"></i>
                </span>
                <div class="notif-item-body">
                    <p class="notif-item-title"><?= htmlspecialchars($n['title']) ?></p>
                    <p class="notif-item-text"><?= htmlspecialchars($n['text']) ?></p>
                    <span class="notif-item-time"><?= htmlspecialchars($n['time']) ?></span>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <p class="notif-empty" id="notifEmpty" <?= empty($notifications) ? '' : 'hidden' ?>>
        You're all caught up. New notifications will show up here.
    </p>
</div>