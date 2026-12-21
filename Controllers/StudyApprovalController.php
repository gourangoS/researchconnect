<?php 

 require "../Models/StudyApprovalModel.php";

session_start();
$_SESSION['studyIdErrMsg'] = "";
$_SESSION['studyTitleErrMsg'] = "";
$_SESSION['researcherNameErrMsg'] = "";
$_SESSION['decisionErrMsg'] = "";
$_SESSION['commentsErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";
$_SESSION['successMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$studyId = htmlspecialchars(trim($_POST['study_id']));
	$studyTitle = htmlspecialchars(trim($_POST['study_title']));
	$researcherName = htmlspecialchars(trim($_POST['researcher_name']));
	$decision = htmlspecialchars($_POST['approval_decision'] ?? "");
	$comments = htmlspecialchars(trim($_POST['admin_comments']));


	$_SESSION['oldStudyId'] = $studyId;
	$_SESSION['oldStudyTitle'] = $studyTitle;
	$_SESSION['oldResearcherName'] = $researcherName;
	$_SESSION['oldDecision'] = $decision;
	$_SESSION['oldComments'] = $comments;

	$hasError = false;

	if ($studyId === "") {
		$_SESSION['studyIdErrMsg'] = "Study ID cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[0-9]+$/", $studyId)) {
		$_SESSION['studyIdErrMsg'] = "Study ID must contain numbers only";
		$hasError = true;
	}

	if ($studyTitle === "") {
		$_SESSION['studyTitleErrMsg'] = "Study title cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[a-zA-Z0-9_ -]+$/", $studyTitle)) {
		$_SESSION['studyTitleErrMsg'] = "Study title can contain letters, numbers, spaces, - and _ only";
		$hasError = true;
	}
	elseif (strlen($studyTitle) > 150) {
		$_SESSION['studyTitleErrMsg'] = "Study title cannot be more than 150 characters";
		$hasError = true;
	}

	if ($researcherName === "") {
		$_SESSION['researcherNameErrMsg'] = "Researcher name cannot be empty";
		$hasError = true;
	}
	elseif (!preg_match("/^[a-zA-Z ]+$/", $researcherName)) {
		$_SESSION['researcherNameErrMsg'] = "Researcher name must contain letters only";
		$hasError = true;
	}

	if ($decision === "") {
		$_SESSION['decisionErrMsg'] = "Please select an approval decision";
		$hasError = true;
	}
	elseif ($decision !== "Pending" and $decision !== "Approved" and $decision !== "Rejected") {
		$_SESSION['decisionErrMsg'] = "Invalid approval decision";
		$hasError = true;
	}


	if (strlen($comments) > 500) {
		$_SESSION['commentsErrMsg'] = "Comments cannot be more than 500 characters";
		$hasError = true;
	}

	if ($hasError) {
		header("Location: StudyApprovalIndexController.php");
		exit();
	}

	
	 if (!studyExists($studyId)) {
		$_SESSION['studyIdErrMsg'] = "No study found with this Study ID";
		header("Location: StudyApprovalIndexController.php");
		exit();
	 }
	
	 $isSaved = saveStudyApproval($studyId, $studyTitle, $researcherName, $decision, $comments);
	 if (!$isSaved) {
		$_SESSION['globalErrMsg'] = "Could not save the decision, please try again";
		header("Location: StudyApprovalIndexController.php");
		exit();
	 }

	unset($_SESSION['oldStudyId']);
	unset($_SESSION['oldStudyTitle']);
	unset($_SESSION['oldResearcherName']);
	unset($_SESSION['oldDecision']);
	unset($_SESSION['oldComments']);

	$_SESSION['successMsg'] = "Study decision saved successfully";
	header("Location: StudyApprovalIndexController.php");
	exit();
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: StudyApprovalIndexController.php");
	exit();
}
?>