<?php 

require "../Models/StudyApprovalModel.php";

session_start();

$search = htmlspecialchars(trim($_POST['search'] ?? ""));
$_SESSION['studies'] = getPendingStudies($search);
$_SESSION['studySearch'] = $search;

header("Location: ../Views/study_approval.php");
exit();
?>