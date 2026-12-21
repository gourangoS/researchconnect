<?php
// Handles the Login page (Form 1) and logout.

class AuthController extends Controller
{
    public function login(): void
    {
        // Already logged in? Go straight to the dashboard.
        if (!empty($_SESSION['user'])) {
            $this->redirect('dashboard');
        }

        $errors = [];
        $old = [
            'role'     => '',
            'email'    => $_COOKIE['remember_email'] ?? '',
            'remember' => isset($_COOKIE['remember_email']) ? '1' : '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = [
                'role'     => $this->post('role'),
                'email'    => $this->post('email'),
                'remember' => $this->post('remember'),
            ];
            $password = $_POST['password'] ?? '';

            // 1) Check the form
            if (!in_array($old['role'], ROLES, true)) {
                $errors['role'] = 'Please choose an option for Role.';
            }
            if ($old['email'] === '') {
                $errors['email'] = 'Email is required.';
            } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            }
            if ($password === '') {
                $errors['password'] = 'Password is required.';
            } elseif (strlen($password) < 6) {
                $errors['password'] = 'Password must be at least 6 characters.';
            }

            // 2) Check the database
            if (!$errors) {
                $user = User::findByEmail($old['email']);
                $ok = $user
                    && $user['role'] === $old['role']
                    && password_verify($password, $user['password']);

                if (!$ok) {
                    $errors['login'] = 'Wrong role, email or password.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'    => (int) $user['id'],
                        'email' => $user['email'],
                        'role'  => $user['role'],
                    ];

                    // Remember me: keep the email in a cookie for 30 days
                    if ($old['remember'] !== '') {
                        setcookie('remember_email', $user['email'], time() + 60 * 60 * 24 * 30, '/');
                    } else {
                        setcookie('remember_email', '', time() - 3600, '/');
                    }

                    flash('Login successful!');
                    $this->redirect('dashboard');
                }
            }
        }

        $this->render('auth/login', [
            'errors' => $errors,
            'old'    => $old,
            'demo'   => User::demoAccounts(),
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('You have been logged out.');
        $this->redirect('login');
    }
}
