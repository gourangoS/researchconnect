<?php 

require "../Models/ApplicantsModel.php";

session_start();

$search = htmlspecialchars(trim($_POST['search'] ?? ""));
$_SESSION['applications'] = getRecentApplications($search);
$_SESSION['applicationSearch'] = $search;

header("Location: ../Views/applicants.php");
exit();
?>