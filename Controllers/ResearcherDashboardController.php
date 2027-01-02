<?php
// Adnan - Researcher dashboard (number cards + Form 5: message participants)
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
require_once __DIR__ . '/../Models/LoginModel.php';
require_once __DIR__ . '/../Models/ValidationModel.php';
require_once __DIR__ . '/../Models/StudyDetailsModel.php';
require_once __DIR__ . '/../Models/CoResearchersModel.php';
require_once __DIR__ . '/../Models/ResearcherDashboardModel.php';


$studies = sdGetStudyList();
$errors = [];
$old = ['study_id' => '', 'subject' => '', 'message' => '', 'send_date' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	foreach ($old as $key => $value) {
		$old[$key] = trim($_POST[$key] ?? '');
	}

	if (!chkStudyInList($old['study_id'], $studies)) {
		$errors['study_id'] = "Please choose an option for Study.";
	}

	if ($old['subject'] === '') {
		$errors['subject'] = "Subject is required.";
	}

	if ($old['message'] === '') {
		$errors['message'] = "Message is required.";
	} elseif (strlen($old['message']) < 10) {
		$errors['message'] = "Message must be at least 10 characters.";
	}

	if ($old['send_date'] === '') {
		$errors['send_date'] = "Send date is required.";
	} elseif (!chkFutureDate($old['send_date'])) {
		$errors['send_date'] = "Please choose today or a future date.";
	}

	if (count($errors) === 0) {
		dashSaveMessage((int)$old['study_id'], $old['subject'], $old['message'], $old['send_date'], currentResearcherId());
		header("Location: index.php?page=researcher-dashboard&ok=1");
		exit();
	}
}

// Numbers for the cards (read from the database)
$totalStudies = dashCountStudies();
$approvedStudies = dashCountStudies('approved');
$pendingStudies = dashCountStudies('pending');
$totalApplications = dashCountApplications();
$totalCoResearchers = coCount();

$latestPeople = array_slice(coGetAll(), 0, 3);
$messages = dashGetMessages(5);
$done = isset($_GET['ok']) ? "Message scheduled!" : "";

$title = 'Researcher Dashboard'; $active = 'dashboard';
include __DIR__ . '/../Views/researcher_dashboard.php';
