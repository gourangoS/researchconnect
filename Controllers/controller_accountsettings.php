<?php
require_once __DIR__ . '/../Models/models_accountsettings.php';

class AccountSettingsController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name'            => trim($_POST['name'] ?? ''),
                'email'           => trim($_POST['email'] ?? ''),
                'currentPassword' => $_POST['currentPassword'] ?? '',
                'newPassword'     => $_POST['newPassword'] ?? '',
                'confirmPassword' => $_POST['confirmPassword'] ?? '',
            ];

            // validation pore ekhane boshbe

            if (!AccountSetting::update($data)) {
                die('Save failed: data folder e file likha jayni.');
            }

            header('Location: index.php?page=participant-account-settings');
            exit;
        }

        $account = AccountSetting::get();

        $words = preg_split('/\s+/', trim($account['name']));
        $initials = mb_strtoupper(mb_substr($words[0], 0, 1));
        if (count($words) > 1) {
            $initials .= mb_strtoupper(mb_substr(end($words), 0, 1));
        }

        require __DIR__ . '/../Views/views_accountsettings.php';
    }
}