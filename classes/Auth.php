<?php
declare(strict_types=1);

/**
 * Handles who is signed in. Controllers call this; it never touches $_POST.
 */
final class Auth
{
    private const SESSION_KEY = 'auth_user';

    public function __construct(private User $users = new User()) {}

    /** Creates a customer account and signs them in. Returns the user. */
    public function register(string $fullName, string $email, string $password): array
    {
        $id   = $this->users->create($fullName, $email, $password, 'customer');
        $user = $this->users->findById($id);
        $this->login($user);
        return $user;
    }

    /** Checks credentials. Returns the user on success, null on failure. */
    public function attempt(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail($email);

        // Always run a hash check so timing doesn't reveal which emails exist.
        $hash  = $user['password'] ?? '$2y$10$usesomesillystringforsalt.invalidhashinvalidhashinvalidhashinv';
        $valid = password_verify($password, $hash);

        if (!$user || !$valid) {
            return null;
        }

        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $this->users->updatePasswordHash((int) $user['id'], $password);
        }

        unset($user['password']);
        $this->login($user);
        return $user;
    }

    public function login(array $user): void
    {
        session_regenerate_id(true); // prevents session fixation
        $_SESSION[self::SESSION_KEY] = [
            'id'        => (int) $user['id'],
            'full_name' => $user['full_name'],
            'email'     => $user['email'],
            'role'      => $user['role'],
        ];
    }

    public function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
        session_regenerate_id(true);
    }

    public function check(): bool
    {
        return isset($_SESSION[self::SESSION_KEY]);
    }

    public function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    /** The signed-in user's id, or null when nobody is signed in. */
    public function id(): ?int
    {
        return $this->user()['id'] ?? null;
    }

    public function isAdmin(): bool
    {
        return ($this->user()['role'] ?? '') === 'admin';
    }
}