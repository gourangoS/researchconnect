<?php 
require "../Models/DocumentReviewModel.php";
session_start();
$_SESSION['reviewDocumentIdErrMsg'] = "";
$_SESSION['reviewStudyIdErrMsg'] = "";
$_SESSION['reviewerNameErrMsg'] = "";
$_SESSION['reviewStatusErrMsg'] = "";
$_SESSION['reviewFeedbackErrMsg'] = "";
$_SESSION['reviewGlobalErrMsg'] = "";
$_SESSION['reviewSuccessMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $documentId = htmlspecialchars(trim($_POST['document_id']));
    $studyId = htmlspecialchars(trim($_POST['study_id']));
    $reviewerName = htmlspecialchars(trim($_POST['reviewer_name']));
    $reviewStatus = htmlspecialchars($_POST['review_status'] ?? "");
    $feedback = htmlspecialchars(trim($_POST['review_feedback']));


    $_SESSION['oldReviewDocumentId'] = $documentId;
    $_SESSION['oldReviewStudyId'] = $studyId;
    $_SESSION['oldReviewerName'] = $reviewerName;
    $_SESSION['oldReviewStatus'] = $reviewStatus;
    $_SESSION['oldReviewFeedback'] = $feedback;

    $hasError = false;

    if ($documentId === "") {
        $_SESSION['reviewDocumentIdErrMsg'] = "Document ID cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[0-9]+$/", $documentId)) {
        $_SESSION['reviewDocumentIdErrMsg'] = "Document ID must contain numbers only";
        $hasError = true;
    }

    if ($studyId === "") {
        $_SESSION['reviewStudyIdErrMsg'] = "Study ID cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[0-9]+$/", $studyId)) {
        $_SESSION['reviewStudyIdErrMsg'] = "Study ID must contain numbers only";
        $hasError = true;
    }

    if ($reviewerName === "") {
        $_SESSION['reviewerNameErrMsg'] = "Reviewer name cannot be empty";
        $hasError = true;
    }
    elseif (!preg_match("/^[a-zA-Z ]+$/", $reviewerName)) {
        $_SESSION['reviewerNameErrMsg'] = "Reviewer name must contain letters only";
        $hasError = true;
    }

    if ($reviewStatus === "") {
        $_SESSION['reviewStatusErrMsg'] = "Please select a review status";
        $hasError = true;
    }
    elseif ($reviewStatus !== "Pending" and $reviewStatus !== "Approved" and $reviewStatus !== "Rejected") {
        $_SESSION['reviewStatusErrMsg'] = "Invalid review status";
        $hasError = true;
    }

    if (strlen($feedback) > 500) {
        $_SESSION['reviewFeedbackErrMsg'] = "Feedback cannot be more than 500 characters";
        $hasError = true;
    }

    if ($hasError) {
        header("Location: DocumentReviewIndexController.php");
        exit();
    }


    if (!documentExists($documentId, $studyId)) {
        $_SESSION['reviewDocumentIdErrMsg'] = "No document found with this Document ID and Study ID";
        header("Location: DocumentReviewIndexController.php");
        exit();
    }


    $isSaved = saveDocumentReview($documentId, $studyId, $reviewerName, $reviewStatus, $feedback);
    if (!$isSaved) {
        $_SESSION['reviewGlobalErrMsg'] = "Could not save the review, please try again";
        header("Location: DocumentReviewIndexController.php");
        exit();
    }
    unset($_SESSION['oldReviewDocumentId']);
    unset($_SESSION['oldReviewStudyId']);
    unset($_SESSION['oldReviewerName']);
    unset($_SESSION['oldReviewStatus']);
    unset($_SESSION['oldReviewFeedback']);

    $_SESSION['reviewSuccessMsg'] = "Document review submitted successfully";
    header("Location: DocumentReviewIndexController.php");
    exit();
}
else {
    $_SESSION['reviewGlobalErrMsg'] = "Something went wrong";
    header("Location: DocumentReviewIndexController.php");
    exit();
}
?>