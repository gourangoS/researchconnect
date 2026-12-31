<?php 

require "../Models/DocumentReviewModel.php";

session_start();

$search = htmlspecialchars(trim($_POST['search'] ?? ""));
$_SESSION['documents'] = getUploadedDocuments($search);
$_SESSION['documentSearch'] = $search;

header("Location: ../Views/document_reveiw.php");
exit();
?>