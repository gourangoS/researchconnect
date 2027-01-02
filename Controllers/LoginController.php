<?php
// Adnan - Login page (Form 1)
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Opened directly (LogoutController comes here): go through index.php
if (basename($_SERVER['SCRIPT_NAME']) === 'LoginController.php') {
	header("Location: ../index.php?page=login&msg=" . urlencode($_GET['msg'] ?? ''));
	exit();
}
require_once __DIR__ . '/../Models/LoginModel.php';
require_once __DIR__ . '/../Models/ValidationModel.php';

// Already logged in? Go to the home page of that role.
if (!empty($_SESSION['email'])) {
	header("Location: " . loginHomePage($_SESSION['role']));
	exit();
}

$roles = [
	'participant'  => 'Participant',
	'researcher'   => 'Researcher',
	'coresearcher' => 'Co-researcher',
	'admin'        => 'Admin'
];

$errors = [];
$old = [
	'role'     => '',
	'email'    => $_COOKIE['remember_email'] ?? '',
	'remember' => isset($_COOKIE['remember_email']) ? '1' : ''
];

// Messages that come from other pages
$notice = '';
if (($_GET['msg'] ?? '') === 'login') {
	$notice = "Please log in first.";
}
if (($_GET['msg'] ?? '') === 'registered') {
	$notice = "Registration successful. Please log in.";
}
if (($_GET['msg'] ?? '') === 'logout') {
	$notice = "You have been logged out.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$old['role'] = $_POST['role'] ?? '';
	$old['email'] = trim($_POST['email'] ?? '');
	$old['remember'] = isset($_POST['remember']) ? '1' : '';
	$password = $_POST['password'] ?? '';

	// 1) Check the form
	if (!array_key_exists($old['role'], $roles)) {
		$errors['role'] = "Please choose an option for Role.";
	}

	if ($old['email'] === '') {
		$errors['email'] = "Email is required.";
	} elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = "Please enter a valid email address.";
	}

	if ($password === '') {
		$errors['password'] = "Password is required.";
	} elseif (strlen($password) < 6) {
		$errors['password'] = "Password must be at least 6 characters.";
	}

	// 2) Check the database
	if (count($errors) === 0) {
		$user = loginFindUser($old['email']);

		$ok = $user
			&& loginCleanRole($user['role']) === loginCleanRole($old['role'])
			&& password_verify($password, $user['password']);

		if (!$ok) {
			$errors['login'] = "Wrong role, email or password.";
		} else {
			session_regenerate_id(true);
			$_SESSION['email'] = $user['email'];
			$_SESSION['role'] = $user['role'];
			$_SESSION['name'] = $user['firstName'] . ' ' . $user['lastName'];

			// Keep this user's own researcher / participant id
			unset($_SESSION['researcher_id'], $_SESSION['participant_id']);
			$role = loginCleanRole($user['role']);
			if ($role === 'researcher') {
				$_SESSION['researcher_id'] = loginProfileId('researchers', $user);
			}
			if ($role === 'participant') {
				$_SESSION['participant_id'] = loginProfileId('participants', $user);
			}

			// Remember me: keep the email for 30 days
			if ($old['remember'] === '1') {
				setcookie('remember_email', $user['email'], time() + 60 * 60 * 24 * 30, '/');
			} else {
				setcookie('remember_email', '', time() - 3600, '/');
			}

			header("Location: " . loginHomePage($user['role']));
			exit();
		}
	}
}

$title = 'Login'; $active = 'login';
include __DIR__ . '/../Views/login.php';
