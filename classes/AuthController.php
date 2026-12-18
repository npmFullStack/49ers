<?php
declare(strict_types=1);

/**
 * Handles the POST side of /signin, /signup and /signout.
 * Uses Post/Redirect/Get: on any problem it flashes errors and redirects back.
 */
final class AuthController
{
    public function __construct(private Auth $auth = new Auth()) {}

    public function login(): never
    {
        $this->guardCsrf('/signin');

        $input = [
            'email'    => trim((string) ($_POST['email'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ];

        $v = (new Validator($input))
            ->required('email', 'Email')->email('email')
            ->required('password', 'Password');

        if ($v->fails()) {
            $this->back('/signin', $v->errors(), ['email' => $input['email']]);
        }

        try {
            $user = $this->auth->attempt($input['email'], $input['password']);
        } catch (PDOException $e) {
            error_log('[49ers] login failed: ' . $e->getMessage());
            flash_set('error', 'Something went wrong. Please try again.');
            redirect('/signin');
        }

        if ($user === null) {
            // One generic message: don't reveal whether the email exists.
            flash_set('error', 'Incorrect email or password.');
            $this->back('/signin', [], ['email' => $input['email']]);
        }

        flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
        redirect(home_path_for($user));
    }

    public function register(): never
    {
        $this->guardCsrf('/signup');

        $input = [
            'firstname'        => trim((string) ($_POST['firstname'] ?? '')),
            'lastname'         => trim((string) ($_POST['lastname'] ?? '')),
            'email'            => trim((string) ($_POST['email'] ?? '')),
            'password'         => (string) ($_POST['password'] ?? ''),
            'confirm_password' => (string) ($_POST['confirm_password'] ?? ''),
        ];
        $old = array_diff_key($input, ['password' => 1, 'confirm_password' => 1]);

        // full_name is VARCHAR(100): 45 + 1 + 45 always fits.
        $v = (new Validator($input))
            ->required('firstname', 'First name')->maxLength('firstname', 45, 'First name')
            ->required('lastname', 'Last name')->maxLength('lastname', 45, 'Last name')
            ->required('email', 'Email')->email('email')->maxLength('email', 100, 'Email')
            ->required('password', 'Password')->minLength('password', 8, 'Password')
            ->maxLength('password', 72, 'Password') // bcrypt only reads 72 bytes
            ->required('confirm_password', 'Confirm password')
            ->matches('confirm_password', 'password', 'Passwords');

        try {
            if (!$v->fails() && (new User())->emailExists($input['email'])) {
                $v->fail('email', 'An account with this email already exists.');
            }

            if ($v->fails()) {
                $this->back('/signup', $v->errors(), $old);
            }

            $user = $this->auth->register(
                $input['firstname'] . ' ' . $input['lastname'],
                $input['email'],
                $input['password']
            );
        } catch (PDOException $e) {
            // 23000 = duplicate email slipped in between the check and the insert
            if ($e->getCode() === '23000') {
                $this->back('/signup', ['email' => 'An account with this email already exists.'], $old);
            }
            error_log('[49ers] signup failed: ' . $e->getMessage());
            flash_set('error', 'Something went wrong. Please try again.');
            redirect('/signup');
        }

        flash_set('success', 'Account created. Welcome to 49ers, ' . $input['firstname'] . '!');
        redirect(home_path_for($user));
    }

    public function logout(): never
    {
        $this->auth->logout();
        flash_set('success', 'You have been signed out.');
        redirect('/signin');
    }

    private function guardCsrf(string $backTo): void
    {
        if (!verify_csrf()) {
            flash_set('error', 'Your session expired. Please try again.');
            redirect($backTo);
        }
    }

    private function back(string $path, array $errors, array $old = []): never
    {
        flash_set('errors', $errors);
        flash_set('old', $old);
        redirect($path);
    }
}
