<?php
declare(strict_types=1);

/**
 * Model for the `menu_items` table.
 */
final class MenuItem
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

    /** All menu items joined with their category name. */
    public function all(): array
    {
        $stmt = $this->db()->query(
            'SELECT mi.id, mi.item_name, mi.category_id, mi.description, mi.price,
                    mi.image, mi.is_available, c.name AS category_name
             FROM menu_items mi
             JOIN categories c ON c.id = mi.category_id
             ORDER BY c.name, mi.item_name'
        );
        return $stmt->fetchAll();
    }

    /** Only items that are currently available (for the customer kiosk). */
    public function available(): array
    {
        $stmt = $this->db()->query(
            'SELECT mi.id, mi.item_name, mi.category_id, mi.description, mi.price,
                    mi.image, mi.is_available, c.name AS category_name
             FROM menu_items mi
             JOIN categories c ON c.id = mi.category_id
             WHERE mi.is_available = 1
             ORDER BY c.name, mi.item_name'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare(
            'SELECT mi.*, c.name AS category_name
             FROM menu_items mi
             JOIN categories c ON c.id = mi.category_id
             WHERE mi.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Create a new item; returns the new id. */
    public function create(array $data): int
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO menu_items (item_name, category_id, description, price, image, is_available)
             VALUES (:item_name, :category_id, :description, :price, :image, :is_available)'
        );
        $stmt->execute([
            'item_name'    => $data['item_name'],
            'category_id'  => (int) $data['category_id'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'image'        => $data['image'] ?? null,
            'is_available' => isset($data['is_available']) ? (int) $data['is_available'] : 1,
        ]);
        return (int) $this->db()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->db()->prepare(
            'UPDATE menu_items
             SET item_name = :item_name, category_id = :category_id,
                 description = :description, price = :price,
                 image = :image, is_available = :is_available
             WHERE id = :id'
        );
        $stmt->execute([
            'id'           => $id,
            'item_name'    => $data['item_name'],
            'category_id'  => (int) $data['category_id'],
            'description'  => $data['description'] ?? null,
            'price'        => $data['price'],
            'image'        => $data['image'] ?? null,
            'is_available' => isset($data['is_available']) ? (int) $data['is_available'] : 1,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db()->prepare('DELETE FROM menu_items WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function toggleAvailability(int $id): void
    {
        $stmt = $this->db()->prepare(
            'UPDATE menu_items SET is_available = NOT is_available WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
    }
}