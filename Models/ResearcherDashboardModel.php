<?php
// Adnan - Researcher dashboard model
// Tables used: studies, applications (read only), study_messages (Form 5)
require_once __DIR__ . '/db.php';

// How many studies? Pass 'approved' / 'pending' / 'rejected', or nothing for all
function dashCountStudies($approval = '') {
	$conn = getConnection();

	if ($approval === '') {
		$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM studies WHERE title <> ''");
		$row = mysqli_fetch_assoc($result);
	} else {
		$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM studies WHERE title <> '' AND approval = ?");
		mysqli_stmt_bind_param($stmt, "s", $approval);
		mysqli_stmt_execute($stmt);
		$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
		mysqli_stmt_close($stmt);
	}

	mysqli_close($conn);
	return (int)$row['total'];
}

// How many applications (table made by a teammate, we only read it)
function dashCountApplications() {
	$conn = getConnection();
	$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM apply_studies WHERE is_withdrawn = 0");
	$row = mysqli_fetch_assoc($result);
	mysqli_close($conn);
	return (int)$row['total'];
}

// CREATE: save a scheduled message
function dashSaveMessage($studyId, $subject, $message, $sendDate, $sentBy) {
	$conn = getConnection();

	$sql = "INSERT INTO study_messages (study_id, subject, message, send_date, researcher_id) VALUES (?, ?, ?, ?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "isssi", $studyId, $subject, $message, $sendDate, $sentBy);
	$saved = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $saved;
}

// READ: latest scheduled messages with the study title (JOIN)
function dashGetMessages($limit) {
	$conn = getConnection();

	$sql = "SELECT m.subject, m.send_date, s.title AS study_title
	        FROM study_messages m
	        LEFT JOIN studies s ON s.id = m.study_id
	        ORDER BY m.id DESC LIMIT ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "i", $limit);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);

	$messages = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$messages[] = $row;
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $messages;
}
