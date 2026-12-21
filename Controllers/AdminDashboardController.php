<?php
session_start();
require_once __DIR__ . '/../Models/StudyModel.php';
require_once __DIR__ . '/../Models/UserModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$id = (int)($_POST['study_id'] ?? 0);
	$action = $_POST['action'] ?? '';
	if ($id > 0 && in_array($action, ['approved', 'rejected'])) {
		setStudyApproval($id, $action);
	}
	header("Location: AdminDashboardController.php");
	exit();
}

$users = countUsers();
$approved = countStudies('approved');
$pending = countStudies('pending');
$apps = countApplications();
$list = getPendingStudies();

$title = 'Admin dashboard'; $active = 'admin';
include __DIR__ . '/../Views/admin_dashboard.php';
