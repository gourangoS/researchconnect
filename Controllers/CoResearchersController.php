<?php
// Adnan - Co-researchers page
//   Form 3: add a co-researcher       (Create)
//   Form 4: change access             (Update)
//   Delete button in the table        (Delete)
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
require_once __DIR__ . '/../Models/LoginModel.php';
require_once __DIR__ . '/../Models/StudyDetailsModel.php';
require_once __DIR__ . '/../Models/CoResearchersModel.php';
require_once __DIR__ . '/../Models/ValidationModel.php';


$studies = sdGetStudyList();
$accessLevels = ['View only', 'Edit', 'Full access'];

$add = ['name' => '', 'email' => '', 'study_id' => '', 'note' => ''];
$addErrors = [];
$upd = ['person_id' => '', 'study_id' => '', 'access' => '', 'reason' => ''];
$updErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$action = $_POST['action'] ?? '';

	// ---------- Form 3: add ----------
	if ($action === 'add') {
		foreach ($add as $key => $value) {
			$add[$key] = trim($_POST[$key] ?? '');
		}

		if ($add['name'] === '') {
			$addErrors['name'] = "Name is required.";
		}

		if ($add['email'] === '') {
			$addErrors['email'] = "Email is required.";
		} elseif (!filter_var($add['email'], FILTER_VALIDATE_EMAIL)) {
			$addErrors['email'] = "Please enter a valid email address.";
		}

		if (!chkStudyInList($add['study_id'], $studies)) {
			$addErrors['study_id'] = "Please choose an option for Study.";
		}

		if ($add['note'] === '') {
			$addErrors['note'] = "Access note is required.";
		}

		if (!isset($addErrors['email']) && !isset($addErrors['study_id'])
			&& coAlreadyOnStudy($add['email'], (int)$add['study_id'], 0)) {
			$addErrors['email'] = "This person is already on this study.";
		}

		if (count($addErrors) === 0) {
			coAdd((int)$add['study_id'], $add['name'], $add['email'], $add['note'], currentResearcherId());
			header("Location: index.php?page=co-researchers&ok=added");
			exit();
		}
	}

	// ---------- Form 4: change access ----------
	if ($action === 'update') {
		foreach ($upd as $key => $value) {
			$upd[$key] = trim($_POST[$key] ?? '');
		}

		$person = ctype_digit($upd['person_id']) ? coFind((int)$upd['person_id']) : null;

		if (!$person) {
			$updErrors['person_id'] = "Please choose an option for Co-researcher.";
		}

		if (!chkStudyInList($upd['study_id'], $studies)) {
			$updErrors['study_id'] = "Please choose an option for Study.";
		}

		if (!in_array($upd['access'], $accessLevels)) {
			$updErrors['access'] = "Please choose an option for Access level.";
		}

		if ($upd['reason'] === '') {
			$updErrors['reason'] = "Reason is required.";
		}

		if ($person && !isset($updErrors['study_id'])
			&& coAlreadyOnStudy($person['email'], (int)$upd['study_id'], (int)$person['id'])) {
			$updErrors['study_id'] = "This person is already on that study.";
		}

		if (count($updErrors) === 0) {
			coChangeAccess((int)$person['id'], (int)$upd['study_id'], $upd['access'], $upd['reason']);
			header("Location: index.php?page=co-researchers&ok=changed");
			exit();
		}
	}

	// ---------- Delete button ----------
	if ($action === 'delete') {
		$id = (int)($_POST['id'] ?? 0);

		if ($id > 0 && coFind($id)) {
			coDelete($id);
		}
		header("Location: index.php?page=co-researchers&ok=deleted");
		exit();
	}
}

$people = coGetAll();

// Green message after a redirect
$messages = [
	'added'   => "Co-researcher added!",
	'changed' => "Access updated!",
	'deleted' => "Co-researcher removed."
];
$done = $messages[$_GET['ok'] ?? ''] ?? "";

$title = 'Co-researchers'; $active = 'co-researchers';
include __DIR__ . '/../Views/co_researchers.php';
