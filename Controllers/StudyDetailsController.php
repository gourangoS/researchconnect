<?php
// Adnan - Study details page (study info + team from the database + Form 2: apply to study)
session_start();
require_once __DIR__ . '/../Models/LoginModel.php';
require_once __DIR__ . '/../Models/ValidationModel.php';
require_once __DIR__ . '/../Models/StudyDetailsModel.php';

loginRequire();

$studies = sdGetStudyList();

// Which study is open? (the first one if none is chosen)
$studyId = (int)($_GET['study_id'] ?? 0);
if (!chkStudyInList($studyId, $studies)) {
	$studyId = count($studies) > 0 ? (int)$studies[0]['id'] : 0;
}

$study = $studyId > 0 ? sdGetStudy($studyId) : null;
$team = $studyId > 0 ? sdGetTeam($studyId) : [];

$errors = [];
$old = ['full_name' => '', 'phone' => '', 'available_date' => '', 'why' => '', 'consent' => ''];

// ---------- Form 2: apply to study ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $study) {
	foreach ($old as $key => $value) {
		$old[$key] = trim($_POST[$key] ?? '');
	}

	if ($old['full_name'] === '') {
		$errors['full_name'] = "Full name is required.";
	}

	if ($old['phone'] === '') {
		$errors['phone'] = "Phone is required.";
	} elseif (!chkPhone($old['phone'])) {
		$errors['phone'] = "Please enter a valid phone number.";
	}

	if ($old['available_date'] === '') {
		$errors['available_date'] = "Available date is required.";
	} elseif (!chkFutureDate($old['available_date'])) {
		$errors['available_date'] = "Please choose today or a future date.";
	}

	if ($old['why'] === '') {
		$errors['why'] = "Why do you want to join? is required.";
	} elseif (strlen($old['why']) < 10) {
		$errors['why'] = "Why do you want to join? must be at least 10 characters.";
	}

	if ($old['consent'] === '') {
		$errors['consent'] = "Please tick this box to continue.";
	}

	if (count($errors) === 0) {
		// No applications table fits this form, so the list is kept in the session
		$_SESSION['applications'][] = [
			'study_id' => $studyId,
			'name'     => $old['full_name'],
			'date'     => $old['available_date']
		];
		header("Location: StudyDetailsController.php?study_id=$studyId&ok=1");
		exit();
	}
}

// Only the applications of this study
$applications = [];
foreach (($_SESSION['applications'] ?? []) as $item) {
	if ((int)$item['study_id'] === $studyId) {
		$applications[] = $item;
	}
}
$applications = array_reverse($applications);

$done = isset($_GET['ok']) ? "Your application has been sent!" : "";

$title = 'Study Details'; $active = 'study-details';
include __DIR__ . '/../Views/study_details.php';
