<?php
session_start();
require_once __DIR__ . '/../Models/UserModel.php';

$roles = ['participant', 'researcher', 'co-researcher', 'admin'];
$errors = [];
$old = ['firstName' => '', 'lastName' => '', 'email' => '', 'organization' => '', 'role' => 'participant'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (($_POST['action'] ?? '') === 'delete') {
		deleteUser($_POST['email'] ?? '');
		header("Location: ManageUsersController.php?ok=deleted");
		exit();
	}

	foreach ($old as $k => $v) {
		$old[$k] = trim(htmlspecialchars($_POST[$k] ?? ''));
	}
	$password = $_POST['password'] ?? '';

	if ($old['firstName'] === '') { $errors['firstName'] = "First name cannot be empty"; }
	if ($old['lastName'] === '') { $errors['lastName'] = "Last name cannot be empty"; }
	if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) { $errors['email'] = "Enter a valid email"; }
	elseif (emailExists($old['email'])) { $errors['email'] = "This email is already registered"; }
	if (!in_array($old['role'], $roles)) { $errors['role'] = "Choose a role"; }
	if (strlen($password) < 8) { $errors['password'] = "Password must be at least 8 characters"; }

	if (count($errors) === 0) {
		addUser($old['email'], $old['firstName'], $old['lastName'], $old['role'], $old['organization'], $password);
		header("Location: ManageUsersController.php?ok=added");
		exit();
	}
}

$users = getAllUsers();
function err($e, $k) { return isset($e[$k]) ? '<span class="err">' . $e[$k] . '</span>' : ''; }

$title = 'Manage users'; $active = 'users';
include __DIR__ . '/../Views/manage_users.php';
