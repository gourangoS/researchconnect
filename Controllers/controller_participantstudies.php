<?php
require_once __DIR__ . '/../Models/models_participantstudies.php';

class ParticipantStudiesController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'study'   => trim($_POST['study'] ?? ''),
                'rating'  => trim($_POST['rating'] ?? ''),
                'comment' => trim($_POST['comment'] ?? ''),
            ];

            // validation pore ekhane boshbe

            if (!ParticipantStudy::saveFeedback($data)) {
                die('Save failed: data folder e file likha jayni.');
            }

            header('Location: index.php?page=participant-studies&feedback=1#feedback');
            exit;
        }

        $studies = ParticipantStudy::all();
        require __DIR__ . '/../Views/views_participantstudies.php';
    }
}