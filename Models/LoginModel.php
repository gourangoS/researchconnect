<?php
// Adnan - Login model (table used: registerdinfo)
require_once __DIR__ . '/db.php';

// Find one user by email
function loginFindUser($email) {
	$conn = getConnection();

	$sql = "SELECT email, firstName, lastName, role, password FROM registerdinfo WHERE email = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "s", $email);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);
	$user = mysqli_fetch_assoc($result);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $user ? $user : null;
}

// "co-researcher" and "coresearcher" are the same role (the team used both spellings)
function loginCleanRole($role) {
	return str_replace('-', '', strtolower(trim($role)));
}

// Which page opens after login
function loginHomePage($role) {
	$role = loginCleanRole($role);

	if ($role === 'admin') {
		return 'AdminDashboardController.php';
	}
	if ($role === 'coresearcher') {
		return 'CoresearcherStudiesController.php';
	}
	if ($role === 'participant') {
		return 'controller_participantstudies.php';
	}
	return 'ResearcherDashboardController.php';
}

// Put this at the top of every page that needs a logged-in user
function loginRequire() {
	if (empty($_SESSION['email'])) {
		header("Location: LoginController.php?msg=login");
		exit();
	}
}
