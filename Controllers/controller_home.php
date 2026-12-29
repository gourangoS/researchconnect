
<?php

require_once __DIR__ . '/../Models/models_home.php';

class HomeController
{
    public function index(): void
    {
        $errors = array();

        $data = array(
            'name' => '',
            'email' => '',
            'department' => '',
            'subject' => '',
            'message' => ''
        );

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data['name'] = trim($_POST['name'] ?? '');
            $data['email'] = trim($_POST['email'] ?? '');
            $data['department'] = trim($_POST['department'] ?? '');
            $data['subject'] = trim($_POST['subject'] ?? '');
            $data['message'] = trim($_POST['message'] ?? '');

            if ($data['name'] === '') {
                $errors['name'] = 'Name is required.';
            }

            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Enter a valid email address.';
            }

            if ($data['department'] === '') {
                $errors['department'] = 'Please select your department.';
            }

            if ($data['subject'] === '') {
                $errors['subject'] = 'Subject is required.';
            }

            if ($data['message'] === '') {
                $errors['message'] = 'Message is required.';
            }

            if (empty($errors)) {

                if (saveContact($data)) {
                    header('Location: index.php?page=home&sent=1#contact');
                    exit;
                } else {
                    $errors['save'] = 'Unable to save your message.';
                }
            }
        }

        $studies = getApprovedStudies();

        require __DIR__ . '/../Views/views_home.php';
    }
}

?>
