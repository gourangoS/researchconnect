<?php 

require_once __DIR__ . "/../Models/ApplicantsModel.php";
require_once __DIR__ . "/../Models/LoginModel.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Opening the page or searching the table: load the list and show the form
if ($_SERVER['REQUEST_METHOD'] !== "POST" or isset($_POST['search'])) {
    if (isset($_POST['search'])) {
        $_SESSION['applicationSearch'] = htmlspecialchars(trim($_POST['search']));
    }
    $_SESSION['applications'] = getRecentApplications($_SESSION['applicationSearch'] ?? "");
    require __DIR__ . '/../Views/applicants.php';
    foreach (['applicantIdErrMsg','applicantStudyIdErrMsg','applicantNameErrMsg','applicantStatusErrMsg','applicantRemarksErrMsg',
        'applicantGlobalErrMsg','applicantSuccessMsg','oldApplicantId','oldApplicantStudyId','oldApplicantName','oldApplicantStatus','oldApplicantRemarks'] as $key) {
        unset($_SESSION[$key]);
    }
    return;
}

$_SESSION['applicantIdErrMsg'] = "";
$_SESSION['applicantStudyIdErrMsg'] = "";
$_SESSION['applicantNameErrMsg'] = "";
$_SESSION['applicantStatusErrMsg'] = "";
$_SESSION['applicantRemarksErrMsg'] = "";
$_SESSION['applicantGlobalErrMsg'] = "";
$_SESSION['applicantSuccessMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $applicantId = htmlspecialchars(trim($_POST['applicant_id']));
    $studyId = htmlspecialchars(trim($_POST['study_id']));
    $applicantName = htmlspecialchars(trim($_POST['applicant_name']));
    $applicationStatus = htmlspecialchars($_POST['application_status'] ?? "");
    $remarks = htmlspecialchars(trim($_POST['researcher_remarks']));


    $_SESSION['oldApplicantId'] = $applicantId;
    $_SESSION['oldApplicantStudyId'] = $studyId;
    $_SESSION['oldApplicantName'] = $applicantName;
    $_SESSION['oldApplicantStatus'] = $applicationStatus;
    $_SESSION['oldApplicantRemarks'] = $remarks;

    $hasError = false;

    if ($applicantId === "") {
        $_SESSION['applicantIdErrMsg'] = "Applicant ID cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[0-9]+$/", $applicantId)) {
        $_SESSION['applicantIdErrMsg'] = "Applicant ID must contain numbers only";
        $hasError = true;
    }

    if ($studyId === "") {
        $_SESSION['applicantStudyIdErrMsg'] = "Study ID cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[0-9]+$/", $studyId)) {
        $_SESSION['applicantStudyIdErrMsg'] = "Study ID must contain numbers only";
        $hasError = true;
    }

    if ($applicantName === "") {
        $_SESSION['applicantNameErrMsg'] = "Applicant name cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $applicantName)) {
        $_SESSION['applicantNameErrMsg'] = "Applicant name must contain letters only";
        $hasError = true;
    }

    if ($applicationStatus === "") {
        $_SESSION['applicantStatusErrMsg'] = "Please select a decision";
        $hasError = true;
    }
    elseif ($applicationStatus !== "Pending" and $applicationStatus !== "Accepted" and $applicationStatus !== "Rejected") {
        $_SESSION['applicantStatusErrMsg'] = "Invalid decision";
        $hasError = true;
    }


    if (strlen($remarks) > 500) {
        $_SESSION['applicantRemarksErrMsg'] = "Remarks cannot be more than 500 characters";
        $hasError = true;
    }

    if ($hasError) {
        header("Location: index.php?page=applicants");
        exit();
    }

    if (!applicationExists($applicantId, $studyId)) {
        $_SESSION['applicantIdErrMsg'] = "No application found for this Applicant ID and Study ID";
        header("Location: index.php?page=applicants");
        exit();
    }

    $isSaved = saveApplicantDecision($applicantId, $studyId, $applicationStatus, $remarks, currentResearcherId());
    if (!$isSaved) {
        $_SESSION['applicantGlobalErrMsg'] = "Could not save the decision, please try again";
        header("Location: index.php?page=applicants");
        exit();
    }

    unset($_SESSION['oldApplicantId']);
    unset($_SESSION['oldApplicantStudyId']);
    unset($_SESSION['oldApplicantName']);
    unset($_SESSION['oldApplicantStatus']);
    unset($_SESSION['oldApplicantRemarks']);

    $_SESSION['applicantSuccessMsg'] = "Applicant decision submitted successfully";
    header("Location: index.php?page=applicants");
    exit();
}
else {
    $_SESSION['applicantGlobalErrMsg'] = "Something went wrong";
    header("Location: index.php?page=applicants");
    exit();
}
?>