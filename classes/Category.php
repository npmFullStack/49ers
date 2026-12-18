<?php
declare(strict_types=1);

/**
 * Model for the `categories` table.
 */
final class Category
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

    /** All categories with the number of menu items in each. */
    public function all(): array
    {
        $stmt = $this->db()->query(
            'SELECT c.id, c.name, COUNT(mi.id) AS item_count
             FROM categories c
             LEFT JOIN menu_items mi ON mi.category_id = c.id
             GROUP BY c.id, c.name
             ORDER BY c.name'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        if ($exceptId !== null) {
            $stmt = $this->db()->prepare(
                'SELECT 1 FROM categories WHERE LOWER(name) = LOWER(:name) AND id <> :id LIMIT 1'
            );
            $stmt->execute(['name' => trim($name), 'id' => $exceptId]);
        } else {
            $stmt = $this->db()->prepare(
                'SELECT 1 FROM categories WHERE LOWER(name) = LOWER(:name) LIMIT 1'
            );
            $stmt->execute(['name' => trim($name)]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(string $name): int
    {
        $stmt = $this->db()->prepare('INSERT INTO categories (name) VALUES (:name)');
        $stmt->execute(['name' => trim($name)]);
        return (int) $this->db()->lastInsertId();
    }

    public function update(int $id, string $name): void
    {
        $stmt = $this->db()->prepare('UPDATE categories SET name = :name WHERE id = :id');
        $stmt->execute(['name' => trim($name), 'id' => $id]);
    }

    /** Returns false if the category still has menu items (FK RESTRICT). */
    public function delete(int $id): bool
    {
        try {
            $stmt = $this->db()->prepare('DELETE FROM categories WHERE id = :id');
            $stmt->execute(['id' => $id]);
            return true;
        } catch (PDOException $e) {
            // 23000 = integrity constraint violation
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }
    }

    public function itemCount(int $id): int
    {
        $stmt = $this->db()->prepare(
            'SELECT COUNT(*) FROM menu_items WHERE category_id = :id'
        );
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }
}