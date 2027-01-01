<?php
require_once __DIR__ . '/../Models/models_participantstudies.php';
require_once __DIR__ . '/../Models/models_accountsettings.php';

class ParticipantStudiesController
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

        $words = preg_split('/\s+/', trim($account['name']));
        $firstName = $words[0];
        $initials = mb_strtoupper(mb_substr($words[0], 0, 1));

        if (count($words) > 1) {
            $initials .= mb_strtoupper(mb_substr(end($words), 0, 1));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_id'])) {
            $saved = ParticipantStudy::apply((int)$_POST['apply_id'], $participantId);

            header('Location: index.php?page=participant-studies&applied=' . ($saved ? '1' : '0'));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'study' => trim($_POST['study'] ?? ''),
                'rating' => trim($_POST['rating'] ?? ''),
                'comment' => trim($_POST['comment'] ?? '')
            ];

            if (
                $data['study'] === '' ||
                !is_numeric($data['rating']) ||
                $data['rating'] < 1 ||
                $data['rating'] > 10 ||
                strlen($data['comment']) < 10 ||
                strlen($data['comment']) > 500
            ) {
                header('Location: index.php?page=participant-studies&feedback=error#feedback');
                exit;
            }

            if (!ParticipantStudy::saveFeedback($data)) {
                die('Feedback could not be saved.');
            }

            header('Location: index.php?page=participant-studies&feedback=1#feedback');
            exit;
        }

        $studies = ParticipantStudy::all($participantId);

        require __DIR__ . '/../Views/views_participantstudies.php';
    }
}