<?php
$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/Controllers/controller_home.php';
        (new HomeController())->index();
        break;



    case 'create-study':
        require_once __DIR__ . '/Controllers/controller_createstudy.php';
        (new CreateStudyController())->index();
        break;


    case 'browse-studies':
        require_once __DIR__ . '/Controllers/controller_browsestudies.php';
        (new BrowseStudiesController())->index();
        break;

    case 'participant-studies':
        require_once __DIR__ . '/Controllers/controller_participantstudies.php';
        (new ParticipantStudiesController())->index();
        break;

    case 'my-applications':
        require_once __DIR__ . '/Controllers/controller_myapplications.php';
        (new MyApplicationsController())->index();
        break;


    case 'participant-account-settings':
        require_once __DIR__ . '/Controllers/controller_accountsettings.php';
        (new AccountSettingsController())->index();
        break;

    default:
        http_response_code(404);
        echo '404 - Page not found';
}