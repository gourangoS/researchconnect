
<?php
require_once __DIR__ . '/../Models/models_participantstudies.php';

class ParticipantStudiesController
{
    public function index(): void
    {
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

        $studies = ParticipantStudy::all();

        require __DIR__ . '/../Views/views_participantstudies.php';
    }
}
