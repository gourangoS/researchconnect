<?php
require_once __DIR__ . '/../Models/models_createstudy.php';

class CreateStudyController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title'         => trim($_POST['title'] ?? ''),
                'category'      => trim($_POST['category'] ?? ''),
                'summary'       => trim($_POST['summary'] ?? ''),
                'eligibility'   => trim($_POST['eligibility'] ?? ''),
                'time'          => trim($_POST['time'] ?? ''),
                'participants'  => trim($_POST['participants'] ?? ''),
                'compensation'  => trim($_POST['compensation'] ?? ''),
                'location'      => trim($_POST['location'] ?? ''),
                'start'         => trim($_POST['start'] ?? ''),
                'end'           => trim($_POST['end'] ?? ''),
                'lead'          => trim($_POST['lead'] ?? ''),
                'contact'       => trim($_POST['contact'] ?? ''),
                'ethics'        => isset($_POST['ethics']) ? 'yes' : 'no',
            ];

            // validation pore ekhane boshbe

            if (!Study::save($data)) {
                die('Save failed: data folder e file likha jayni.');
            }

            header('Location: index.php?page=create-study&created=1');
            exit;
        }

        $studies = Study::all();
        require __DIR__ . '/../Views/views_createstudy.php';
    }
}