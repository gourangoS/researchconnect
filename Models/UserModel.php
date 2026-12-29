<?php
require_once __DIR__ . '/Database.php';

function countUsers() {
	return (int)getPdo()->query("SELECT COUNT(*) FROM registerdinfo")->fetchColumn();
}

function getAllUsers() {
	return getPdo()->query("SELECT email, firstName, lastName, role, organization FROM registerdinfo ORDER BY firstName")->fetchAll();
}

function emailExists($email) {
	$stmt = getPdo()->prepare("SELECT COUNT(*) FROM registerdinfo WHERE email = ?");
	$stmt->execute([$email]);
	return $stmt->fetchColumn() > 0;
}

function addUser($email, $first, $last, $role, $org, $password) {
	getPdo()->prepare("INSERT INTO registerdinfo (email, firstName, lastName, role, organization, password, confirmPassword) VALUES (?, ?, ?, ?, ?, ?, '')")
		->execute([$email, $first, $last, $role, $org, password_hash($password, PASSWORD_DEFAULT)]);
}

function deleteUser($email) {
	getPdo()->prepare("DELETE FROM registerdinfo WHERE email = ?")->execute([$email]);
}
