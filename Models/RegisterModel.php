<?php 

require_once __DIR__ . "/DB_connection.php";

function emailExists($email) {
	$conn = getConnection();
	if (!$conn) {
		return false;
	}

	$sql = "SELECT email FROM registerdinfo WHERE email = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "s", $email);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_store_result($stmt);

	$found = mysqli_stmt_num_rows($stmt) > 0;

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $found;
}

function registerUser($fname, $lname, $email, $role, $organization, $password) {
	$conn = getConnection();
	if (!$conn) {
		return false;
	}

	// password hash 
	$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

	$sql = "INSERT INTO registerdinfo (email, firstName, lastName, role, organization, password)
	VALUES (?, ?, ?, ?, ?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "ssssss", $email, $fname, $lname, $role, $organization, $hashedPassword);

	$isSaved = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $isSaved;
}
?>