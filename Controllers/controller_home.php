<?php
require_once __DIR__ . '/../Models/models_home.php';

class HomeController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'       => trim($_POST['name'] ?? ''),
                'email'      => trim($_POST['email'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
                'subject'    => trim($_POST['subject'] ?? ''),
                'message'    => trim($_POST['message'] ?? ''),
            ];

            // validation pore ekhane boshbe

            if (!Contact::save($data)) {
                die('Save failed: data folder e file likha jayni.');
            }

            header('Location: index.php?page=home&sent=1#contact');
            exit;
        }

        require __DIR__ . '/../Views/views_home.php';
    }
}