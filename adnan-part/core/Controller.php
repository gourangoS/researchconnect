<?php
// Parent class for all controllers. Holds the shared small tools.

abstract class Controller
{
    // Load a view file and give it the data it needs
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../views/' . $view . '.php';
    }

    // Send the browser to another page and stop
    protected function redirect(string $page, array $params = []): void
    {
        header('Location: ' . url($page, $params));
        exit;
    }

    // Only logged-in users may see the page
    protected function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            flash('Please log in first.');
            $this->redirect('login');
        }
    }

    // Read one value from the submitted form
    protected function post(string $key): string
    {
        return trim($_POST[$key] ?? '');
    }
}
