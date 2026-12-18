<?php
declare(strict_types=1);

/**
 * Handles the customer checkout flow.
 * Route: POST /order/checkout
 */
final class OrderController
{
    /**
     * Validate the cart, create the order, then send the customer back to /order
     * where the active-order banner shows the new ticket.
     */
    public function checkout(): void
    {
        require_login();

        $userId   = auth()->id();
        $cartJson = $_POST['cart'] ?? '';
        $cart     = json_decode($cartJson, true);

        // ---- Validate cart payload ----
        if (!is_array($cart) || !$cart) {
            flash_set('error', 'Your cart is empty.');
            redirect('/order');
        }

        $orderType = $_POST['order_type'] ?? 'dine_in';
        if (!in_array($orderType, ['dine_in', 'takeout'], true)) {
            $orderType = 'dine_in';
        }

        // ---- Validate every item against the database ----
        $menuModel = new MenuItem();
        $items     = [];

        foreach ($cart as $row) {
            $id  = (int) ($row['id']  ?? 0);
            $qty = max(1, (int) ($row['qty'] ?? 1));

            $menuItem = $menuModel->findById($id);
            if (!$menuItem || !$menuItem['is_available']) {
                flash_set('error', 'One of your items is no longer available. Please review your cart.');
                redirect('/order');
            }

            $items[] = [
                'menu_item_id' => $id,
                'quantity'     => $qty,
            ];
        }

        // ---- Create the order (transactional) ----
        try {
            $orderModel = new Order();
            $orderId    = $orderModel->create($userId, $items, $orderType);
        } catch (Throwable $e) {
            flash_set('error', 'We could not place your order. Please try again.');
            redirect('/order');
        }

        flash_set('success', 'Order #' . $orderId . ' placed! We are preparing it now.');
        redirect('/order');
    }
}