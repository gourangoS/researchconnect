<?php 
require_once __DIR__ . "/../Models/DocumentUploadModel.php";
require_once __DIR__ . "/../Models/LoginModel.php";
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Just opening the page: show the form, then forget the old messages
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
	require __DIR__ . '/../Views/document_upload.php';
	foreach (['uploadStudyIdErrMsg','uploadTitleErrMsg','uploadTypeErrMsg','uploadDescriptionErrMsg','uploadFileErrMsg','uploadGlobalErrMsg',
		'uploadSuccessMsg','oldUploadStudyId','oldUploadTitle','oldUploadType','oldUploadDescription'] as $key) {
		unset($_SESSION[$key]);
	}
	return;
}

$_SESSION['uploadStudyIdErrMsg'] = "";
$_SESSION['uploadTitleErrMsg'] = "";
$_SESSION['uploadTypeErrMsg'] = "";
$_SESSION['uploadDescriptionErrMsg'] = "";
$_SESSION['uploadFileErrMsg'] = "";
$_SESSION['uploadGlobalErrMsg'] = "";
$_SESSION['uploadSuccessMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$studyId = htmlspecialchars(trim($_POST['study_id']));
	$documentTitle = htmlspecialchars(trim($_POST['document_title']));
	$documentType = htmlspecialchars($_POST['document_type'] ?? "");
	$description = htmlspecialchars(trim($_POST['document_description']));

	
	$_SESSION['oldUploadStudyId'] = $studyId;
	$_SESSION['oldUploadTitle'] = $documentTitle;
	$_SESSION['oldUploadType'] = $documentType;
	$_SESSION['oldUploadDescription'] = $description;

	$hasError = false;

	if ($studyId === "") {
		$_SESSION['uploadStudyIdErrMsg'] = "Study ID cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[0-9]+$/", $studyId)) {
		$_SESSION['uploadStudyIdErrMsg'] = "Study ID must contain numbers only";
		$hasError = true;
	}

	if ($documentTitle === "") {
		$_SESSION['uploadTitleErrMsg'] = "Document title cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[a-zA-Z0-9_ -]+$/", $documentTitle)) {
		$_SESSION['uploadTitleErrMsg'] = "Document title can contain letters, numbers, spaces, - and _ only";
		$hasError = true;
	}
	elseif (strlen($documentTitle) > 100) {
		$_SESSION['uploadTitleErrMsg'] = "Document title cannot be more than 100 characters";
		$hasError = true;
	}

	if ($documentType === "") {
		$_SESSION['uploadTypeErrMsg'] = "Please select a document type";
		$hasError = true;
	}
	elseif ($documentType !== "Abstract" and $documentType !== "Reference Paper" and $documentType !== "Other") {
		$_SESSION['uploadTypeErrMsg'] = "Invalid document type";
		$hasError = true;
	}

	if (strlen($description) > 300) {
		$_SESSION['uploadDescriptionErrMsg'] = "Description cannot be more than 300 characters";
		$hasError = true;
	}

	// file check
	if (!isset($_FILES['document_file']) or $_FILES['document_file']['error'] === UPLOAD_ERR_NO_FILE) {
		$_SESSION['uploadFileErrMsg'] = "Please choose a file to upload";
		$hasError = true;
	}
	elseif ($_FILES['document_file']['error'] === UPLOAD_ERR_INI_SIZE or $_FILES['document_file']['error'] === UPLOAD_ERR_FORM_SIZE) {
		$_SESSION['uploadFileErrMsg'] = "File is too large";
		$hasError = true;
	}
	elseif ($_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
		$_SESSION['uploadFileErrMsg'] = "File upload failed, please try again";
		$hasError = true;
	}
	else {
		$fileName = $_FILES['document_file']['name'];
		$fileSize = $_FILES['document_file']['size'];
		$fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

		if ($fileExtension !== "pdf" and $fileExtension !== "doc" and $fileExtension !== "docx") {
			$_SESSION['uploadFileErrMsg'] = "Only PDF, DOC and DOCX files are allowed";
			$hasError = true;
		}
		elseif ($fileSize > 5 * 1024 * 1024) {
			$_SESSION['uploadFileErrMsg'] = "File size cannot be more than 5 MB";
			$hasError = true;
		}
	}

	    if ($hasError) {
        header("Location: index.php?page=study-documents");
        exit();
    }

    $uploadedById = currentResearcherId();

    $filePath = moveUploadedDocument($_FILES['document_file']['tmp_name'], $fileExtension);
    if (!$filePath) {
        $_SESSION['uploadGlobalErrMsg'] = "Could not store the file, please try again";
        header("Location: index.php?page=study-documents");
        exit();
    }

    $isSaved = saveDocument($studyId, $uploadedById, $documentTitle, $documentType, $description, $filePath);
    if (!$isSaved) {
        $_SESSION['uploadGlobalErrMsg'] = "Could not save the document, please try again";
        header("Location: index.php?page=study-documents");
        exit();
    }

    unset($_SESSION['oldUploadStudyId']);
	unset($_SESSION['oldUploadTitle']);
	unset($_SESSION['oldUploadType']);
	unset($_SESSION['oldUploadDescription']);

	$_SESSION['uploadSuccessMsg'] = "Document uploaded successfully";
	header("Location: index.php?page=study-documents");
	exit();
}
else {
	$_SESSION['uploadGlobalErrMsg'] = "Something went wrong";
	header("Location: index.php?page=study-documents");
	exit();
}
?>