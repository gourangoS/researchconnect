<?php
require_once __DIR__ . '/../Models/models_myapplications.php';

class MyApplicationsController
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

     
        if (!isset($_SESSION['participant_id'])) {
            $_SESSION['participant_id'] = 1;
        }

        $participant = getParticipant((int)$_SESSION['participant_id']);

        if (!$participant) {
            die('Participant not found in database.');
        }

        $participantId = (int)$participant['id'];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'application_id' => (int)($_POST['study'] ?? 0),
                'reason' => trim($_POST['withdrawReason'] ?? ''),
                'comments' => trim($_POST['withdrawComments'] ?? '')
            ];

            $allowedReasons = [
                'Schedule Conflict',
                'Personal Reasons',
                'No Longer Interested',
                'Unable to Meet Requirements',
                'Other'
            ];

            if (
                $data['application_id'] <= 0 ||
                !in_array($data['reason'], $allowedReasons, true) ||
                !isset($_POST['withdrawConfirm'])
            ) {
                $error = 'Please complete all required fields and confirm your withdrawal.';
            } else {

                if (saveWithdrawal($data, $participantId)) {
                    header('Location: index.php?page=my-applications&withdrawn=1#withdraw');
                    exit;
                } else {
                    $error = 'Unable to withdraw this application. Please try again.';
                }
            }
        }

        $applications = getApplications($participantId);

        $pendingApplications = getPendingApplications($participantId);

        $counts = array_count_values(array_column($applications, 'status'));

        $total = count($applications);
        $pending = $counts['Pending'] ?? 0;
        $accepted = $counts['Accepted'] ?? 0;
        $rejected = $counts['Rejected'] ?? 0;

        require __DIR__ . '/../Views/views_myapplications.php';
    }
}
?>