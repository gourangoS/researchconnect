<?php

require_once __DIR__ . '/../Models/models_accountsettings.php';

class AccountSettingsController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

       
        if (!isset($_SESSION['participant_id'])) {
            $_SESSION['participant_id'] = 1;
        }

        $participantId = (int)$_SESSION['participant_id'];

        $account = AccountSetting::getById($participantId);

        if (!$account || strtolower($account['role']) !== 'participant') {
            die('Participant account could not be found.');
        }

        $_SESSION['participant_name'] = $account['name'];
        $_SESSION['participant_role'] = $account['role'];

        $errors = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'name'            => trim($_POST['name'] ?? ''),
                'email'           => trim($_POST['email'] ?? ''),
                'currentPassword' => $_POST['currentPassword'] ?? '',
                'newPassword'     => $_POST['newPassword'] ?? '',
                'confirmPassword' => $_POST['confirmPassword'] ?? ''
            ];

            $errors = $this->validate($data, $account);

            if (empty($errors) && $data['email'] !== ''
                && AccountSetting::emailExists($data['email'], $participantId)) {
                $errors['email'] = 'This email is already used by another account.';
            }

            if (empty($errors)) {

                $newName  = $data['name'] !== '' ? $data['name'] : $account['name'];
                $newEmail = $data['email'] !== '' ? $data['email'] : ($account['email'] ?? '');
                $newHash  = $account['password_hash'] ?? '';

                if ($this->passwordRequested($data)) {
                    $newHash = password_hash($data['newPassword'], PASSWORD_DEFAULT);
                }

                if (AccountSetting::update($participantId, $newName, $newEmail, $newHash)) {

                    $updatedAccount = AccountSetting::getById($participantId);

                    if ($updatedAccount) {
                        $_SESSION['participant_name'] = $updatedAccount['name'];
                        $_SESSION['participant_role'] = $updatedAccount['role'];
                    }

                    header('Location: index.php?page=participant-account-settings&updated=1');
                    exit;
                }

                $errors['form'] = 'Information could not be saved. Please try again.';
            }

            $account = AccountSetting::getById($participantId);
        }

        if (isset($_GET['updated']) && $_GET['updated'] === '1') {
            $success = 'Your account information has been updated successfully.';
        }

        $words = preg_split('/\s+/', trim($account['name']));

        $initials = mb_strtoupper(mb_substr($words[0], 0, 1));

        if (count($words) > 1) {
            $initials .= mb_strtoupper(mb_substr(end($words), 0, 1));
        }

        require __DIR__ . '/../Views/views_accountsettings.php';
    }

    private function passwordRequested(array $d): bool
    {
        return $d['currentPassword'] !== ''
            || $d['newPassword'] !== ''
            || $d['confirmPassword'] !== '';
    }

    private function validate(array $d, array $account): array
    {
        $errors = [];

        // Name (optional)
        if ($d['name'] !== '') {
            if (mb_strlen($d['name']) < 3 || mb_strlen($d['name']) > 100) {
                $errors['name'] = 'Name must be between 3 and 100 characters.';
            } elseif (!preg_match("/^[\p{L} .'-]+$/u", $d['name'])) {
                $errors['name'] = 'Please enter a valid name.';
            }
        }

        // Email (optional)
        if ($d['email'] !== '') {
            if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            } elseif (strlen($d['email']) > 255) {
                $errors['email'] = 'Email must be 255 characters or less.';
            }
        }

        // Password (only if any password field is filled)
        $passwordRequested = $this->passwordRequested($d);

        if ($passwordRequested) {

            if ($d['newPassword'] === '') {
                $errors['newPassword'] = 'Enter your new password.';
            } elseif (strlen($d['newPassword']) < 8) {
                $errors['newPassword'] = 'Password must be at least 8 characters.';
            }

            if ($d['confirmPassword'] === '') {
                $errors['confirmPassword'] = 'Confirm your new password.';
            } elseif ($d['newPassword'] !== $d['confirmPassword']) {
                $errors['confirmPassword'] = 'Passwords do not match.';
            }

            if (!empty($account['password_hash'])) {
                if ($d['currentPassword'] === '') {
                    $errors['currentPassword'] = 'Enter your current password.';
                } elseif (!password_verify($d['currentPassword'], $account['password_hash'])) {
                    $errors['currentPassword'] = 'Current password is incorrect.';
                }
            }
        }

        // Kichui na dile
        if ($d['name'] === '' && $d['email'] === '' && !$passwordRequested) {
            $errors['form'] = 'Please enter something to update.';
        }

        return $errors;
    }
}