<?php
require_once __DIR__ . '/../Models/models_myapplications.php';

class MyApplicationsController
{
    public function index(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'study'    => trim($_POST['studySearch'] ?? ''),
                'reason'   => trim($_POST['withdrawReason'] ?? ''),
                'comments' => trim($_POST['withdrawComments'] ?? ''),
                'confirm'  => isset($_POST['withdrawConfirm']) ? 'yes' : 'no',
            ];

            // validation pore ekhane boshbe

            if (!MyApplication::saveWithdrawal($data)) {
                die('Save failed: data folder e file likha jayni.');
            }

            header('Location: index.php?page=my-applications&withdrawn=1#withdraw');
            exit;
        }

        $applications = MyApplication::all();
        $counts   = array_count_values(array_column($applications, 'status'));
        $total    = count($applications);
        $pending  = $counts['Pending'] ?? 0;
        $accepted = $counts['Accepted'] ?? 0;
        $rejected = $counts['Rejected'] ?? 0;

        require __DIR__ . '/../Views/views_myapplications.php';
    }
}