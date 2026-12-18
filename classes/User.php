<?php
declare(strict_types=1);

/**
 * Model for the `users` table. All queries use prepared statements.
 */
final class User
{
    private ?PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db; // connects lazily, so pages that don't need the DB still load
    }

    private function db(): PDO
    {
        return $this->db ??= Database::connection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare(
            'SELECT id, full_name, email, role, created_at FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    /** Includes the password hash — only use it for signing in. */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->db()->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => strtolower(trim($email))]);
        return (bool) $stmt->fetchColumn();
    }

    /** Inserts a user (password is hashed here) and returns the new id. */
    public function create(string $fullName, string $email, string $password, string $role = 'customer'): int
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO users (full_name, email, password, role)
             VALUES (:full_name, :email, :password, :role)'
        );
        $stmt->execute([
            'full_name' => $fullName,
            'email'     => strtolower(trim($email)),
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role'      => $role,
        ]);

        return (int) $this->db()->lastInsertId();
    }

    public function updatePasswordHash(int $id, string $password): void
    {
        $stmt = $this->db()->prepare('UPDATE users SET password = :password WHERE id = :id');
        $stmt->execute(['password' => password_hash($password, PASSWORD_DEFAULT), 'id' => $id]);
    }
}
