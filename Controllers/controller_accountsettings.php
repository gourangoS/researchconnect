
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

            $participant = AccountSetting::getByName('Sabbir Hossain');

            if (!$participant) {
                die('Participant account not found.');
            }

            $_SESSION['participant_id'] = (int)$participant['id'];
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
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'currentPassword' => $_POST['currentPassword'] ?? '',
                'newPassword' => $_POST['newPassword'] ?? '',
                'confirmPassword' => $_POST['confirmPassword'] ?? ''
            ];

            $result = AccountSetting::update($participantId, $data);

            if ($result['success']) {

                $updatedAccount = AccountSetting::getById($participantId);

                if ($updatedAccount) {
                    $_SESSION['participant_name'] = $updatedAccount['name'];
                    $_SESSION['participant_role'] = $updatedAccount['role'];
                }

                header(
                    'Location: index.php?page=participant-account-settings&updated=1'
                );

                exit;
            }

            $errors = $result['errors'];

            $account = AccountSetting::getById($participantId);
        }

        if (isset($_GET['updated']) && $_GET['updated'] === '1') {
            $success = 'Your account information has been updated successfully.';
        }

        $words = preg_split('/\s+/', trim($account['name']));

        $initials = mb_strtoupper(
            mb_substr($words[0], 0, 1)
        );

        if (count($words) > 1) {
            $initials .= mb_strtoupper(
                mb_substr(end($words), 0, 1)
            );
        }

        require __DIR__ . '/../Views/views_accountsettings.php';
    }
}
