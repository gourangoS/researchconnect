<?php
session_start();
require_once __DIR__ . '/../Models/StudyModel.php';
require_once __DIR__ . '/../Models/DocumentModel.php';

$study_id = (int)($_GET['study_id'] ?? 0);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$docTitle = trim(htmlspecialchars($_POST['document_title'] ?? ''));
	$docDesc  = trim(htmlspecialchars($_POST['document_description'] ?? ''));
	$docType  = $_POST['doc_type'] ?? '';

	if ($docTitle === "") { $error = "Document title cannot be empty"; }
	elseif (!in_array($docType, ['Abstract', 'Reference paper', 'Other'])) { $error = "Choose a document type"; }
	elseif (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) { $error = "Choose a PDF file to upload"; }
	elseif (strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)) !== 'pdf') { $error = "Only PDF files are allowed"; }
	else {
		$dir = __DIR__ . '/../Uploads/';
		if (!is_dir($dir)) { mkdir($dir); }
		$name = time() . '_' . bin2hex(random_bytes(6)) . '.pdf';
		move_uploaded_file($_FILES['file']['tmp_name'], $dir . $name);
		addDocument($study_id, $_SESSION['user_id'] ?? null, $docTitle, $docDesc, $docType, 'Uploads/' . $name);
		header("Location: WorkspaceController.php?study_id=$study_id&ok=1");
		exit();
	}
}

$docs = getDocumentsByStudy($study_id);
$studyTitle = getStudyTitle($study_id) ?: 'Study not found';

$title = 'Workspace'; $active = 'workspace';
include __DIR__ . '/../Views/coresearcher_workspace.php';
