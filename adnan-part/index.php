<?php
// Front controller: every request comes here first.
// The "page" in the address decides which controller runs.
//   index.php?page=login
//   index.php?page=dashboard
//   index.php?page=co-researchers
//   index.php?page=study-details

session_start();

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/helpers.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Controller.php';

require_once __DIR__ . '/models/User.php';
require_once __DIR__ . '/models/CoResearcher.php';

require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/DashboardController.php';
require_once __DIR__ . '/controllers/CoResearcherController.php';
require_once __DIR__ . '/controllers/StudyController.php';

$page   = $_GET['page'] ?? 'login';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

try {
    switch ($page) {
        case 'login':
            (new AuthController())->login();
            break;

        case 'logout':
            (new AuthController())->logout();
            break;

        case 'dashboard':
            $controller = new DashboardController();
            $isPost ? $controller->sendMessage() : $controller->index();
            break;

        case 'co-researchers':
            $controller = new CoResearcherController();
            $isPost ? $controller->handlePost() : $controller->index();
            break;

        case 'study-details':
            $controller = new StudyController();
            $isPost ? $controller->apply() : $controller->index();
            break;

        default:
            http_response_code(404);
            echo 'Page not found. <a href="index.php">Go to login</a>';
    }
} catch (mysqli_sql_exception $error) {
    // Most common reason: MySQL is not running or database.sql was not imported
    http_response_code(500);
    echo '<h2>Database error</h2>';
    echo '<p>Start MySQL, import <code>database.sql</code> and check <code>config/config.php</code>.</p>';
    echo '<p><small>' . e($error->getMessage()) . '</small></p>';
}
