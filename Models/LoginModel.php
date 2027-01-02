<?php
// Adnan - Login model (table used: registerdinfo)
require_once __DIR__ . '/db.php';

// Find one user by email
function loginFindUser($email) {
	$conn = getConnection();

	$sql = "SELECT id, email, firstName, lastName, role, organization, password FROM registerdinfo WHERE email = ?";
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
		return 'index.php?page=home';
	}
	if ($role === 'coresearcher') {
		return 'index.php?page=home';
	}
	if ($role === 'participant') {
		return 'index.php?page=participant-studies';
	}
	return 'index.php?page=researcher-dashboard';
}

// Put this at the top of every page that needs a logged-in user
function loginRequire() {
	if (empty($_SESSION['email'])) {
		header("Location: index.php?page=login&msg=login");
		exit();
	}
}

// Find the researchers / participants row of this registered user.
// If there is none yet, link the row with the same email, or make a new one.
function loginProfileId($table, $user) {
	$conn = getConnection();
	$regId = (int)$user['id'];
	$email = $user['email'];
	$name = $user['firstName'] . ' ' . $user['lastName'];

	$stmt = mysqli_prepare($conn, "SELECT id FROM $table WHERE registeredinfo_id = ?");
	mysqli_stmt_bind_param($stmt, "i", $regId);
	mysqli_stmt_execute($stmt);
	$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	if (!$row) {
		$stmt = mysqli_prepare($conn, "SELECT id FROM $table WHERE email = ? LIMIT 1");
		mysqli_stmt_bind_param($stmt, "s", $email);
		mysqli_stmt_execute($stmt);
		$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

		if ($row) {
			$stmt = mysqli_prepare($conn, "UPDATE $table SET registeredinfo_id = ? WHERE id = ?");
			mysqli_stmt_bind_param($stmt, "ii", $regId, $row['id']);
			mysqli_stmt_execute($stmt);
		} else {
			if ($table === 'participants') {
				$stmt = mysqli_prepare($conn, "INSERT INTO participants (name, role, email, password_hash, registeredinfo_id) VALUES (?, 'Participant', ?, ?, ?)");
				mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $user['password'], $regId);
			} else {
				$university = $user['organization'] === 'AIUB' ? 'American International University-Bangladesh (AIUB)' : '';
				$stmt = mysqli_prepare($conn, "INSERT INTO researchers (name, email, university, department, registeredinfo_id) VALUES (?, ?, ?, '', ?)");
				mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $university, $regId);
			}
			mysqli_stmt_execute($stmt);
			$row = ['id' => mysqli_insert_id($conn)];
		}
	}

	mysqli_close($conn);
	return (int)$row['id'];
}

// Logged-in researcher's id. Without login the pages still open, as researcher 1.
function currentResearcherId() {
	if (!empty($_SESSION['researcher_id'])) {
		return (int)$_SESSION['researcher_id'];
	}

	$conn = getConnection();
	$result = mysqli_query($conn, "SELECT id FROM researchers WHERE id = 1");
	$row = mysqli_fetch_assoc($result);
	mysqli_close($conn);
	return $row ? 1 : null;
}
