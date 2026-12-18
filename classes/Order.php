<?php
declare(strict_types=1);

/**
 * Model for `orders` and `order_items`.
 * The DB triggers compute subtotal and total_amount automatically.
 */
final class Order
{
    private ?PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db;
    }

    private function db(): PDO
    {
        return $this->db ??= Database::connection();
    }

    /**
     * Create an order with its items in one transaction.
     * $items = [ ['menu_item_id' => int, 'quantity' => int], ... ]
     * Returns the new order id.
     */
    public function create(int $userId, array $items, string $orderType = 'dine_in'): int
    {
        $pdo = $this->db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO orders (user_id, order_type, status)
                 VALUES (:user_id, :order_type, :status)'
            );
            $stmt->execute([
                'user_id'    => $userId,
                'order_type' => $orderType,
                'status'     => 'placed',
            ]);
            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare(
                'INSERT INTO order_items (order_id, menu_item_id, quantity)
                 VALUES (:order_id, :menu_item_id, :quantity)'
            );

            foreach ($items as $item) {
                $qty = max(1, (int) $item['quantity']);
                $itemStmt->execute([
                    'order_id'     => $orderId,
                    'menu_item_id' => (int) $item['menu_item_id'],
                    'quantity'     => $qty,
                ]);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** All orders for one user, newest first, with item count and status. */
    public function byUser(int $userId): array
    {
        $stmt = $this->db()->prepare(
            'SELECT o.id, o.order_date, o.total_amount, o.order_type, o.status,
                    (SELECT COALESCE(SUM(oi.quantity), 0)
                     FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             WHERE o.user_id = :user_id
             ORDER BY o.id DESC'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    /** One order with its line items (joined with menu item names/images). */
    public function findWithItems(int $orderId): ?array
    {
        $stmt = $this->db()->prepare(
            'SELECT o.*, u.full_name AS customer_name
             FROM orders o
             JOIN users u ON u.id = o.user_id
             WHERE o.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $orderId]);
        $order = $stmt->fetch();
        if (!$order) return null;

        $itemStmt = $this->db()->prepare(
            'SELECT oi.id, oi.menu_item_id, oi.quantity, oi.subtotal,
                    mi.item_name, mi.image, mi.price
             FROM order_items oi
             JOIN menu_items mi ON mi.id = oi.menu_item_id
             WHERE oi.order_id = :id
             ORDER BY oi.id'
        );
        $itemStmt->execute(['id' => $orderId]);
        $order['items'] = $itemStmt->fetchAll();
        return $order;
    }

    /** All orders (admin view), newest first. */
    public function all(): array
    {
        $stmt = $this->db()->query(
            'SELECT o.id, o.order_date, o.total_amount, o.order_type, o.status,
                    u.full_name AS customer_name,
                    (SELECT COALESCE(SUM(oi.quantity), 0)
                     FROM order_items oi WHERE oi.order_id = o.id) AS item_count
             FROM orders o
             JOIN users u ON u.id = o.user_id
             ORDER BY o.id DESC'
        );
        return $stmt->fetchAll();
    }

    /**
     * The current order being prepared/served for the kiosk board.
     * Returns the latest non-completed, non-cancelled order for this user.
     */
    public function activeForUser(int $userId): ?array
    {
        $stmt = $this->db()->prepare(
            'SELECT id, status, total_amount, order_date
             FROM orders
             WHERE user_id = :user_id
               AND status IN ("placed", "preparing")
             ORDER BY id DESC
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function updateStatus(int $orderId, string $status): void
    {
        $allowed = ['placed', 'preparing', 'served', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            throw new InvalidArgumentException('Invalid status');
        }
        $stmt = $this->db()->prepare(
            'UPDATE orders SET status = :status WHERE id = :id'
        );
        $stmt->execute(['status' => $status, 'id' => $orderId]);
    }

    public function cancel(int $orderId, int $userId): bool
    {
        $stmt = $this->db()->prepare(
            'UPDATE orders SET status = "cancelled"
             WHERE id = :id AND user_id = :user_id AND status = "placed"'
        );
        $stmt->execute(['id' => $orderId, 'user_id' => $userId]);
        return $stmt->rowCount() > 0;
    }

  /** Latest order id with the given status, or null. */
public function latestByStatus(string $status): ?int
{
    $allowed = ['placed', 'preparing', 'served', 'cancelled'];
    if (!in_array($status, $allowed, true)) {
        return null;
    }

    $stmt = $this->db()->prepare(
        'SELECT id FROM orders WHERE status = :status ORDER BY id DESC LIMIT 1'
    );
    $stmt->execute(['status' => $status]);

    $id = $stmt->fetchColumn();
    return $id !== false ? (int) $id : null;
}
}