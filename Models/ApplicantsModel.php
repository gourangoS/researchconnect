<?php 

require_once __DIR__ . "/DB_connection.php";

define("APPLICATIONS_TABLE", "applications");

function applicationExists($participantId, $studyId) {
	$conn = getConnection();
	if (!$conn) {
		return false;
	}

	$sql = "SELECT id FROM " . APPLICATIONS_TABLE . " WHERE participant_id = ? AND study_id = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "ii", $participantId, $studyId);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_store_result($stmt);

	$found = mysqli_stmt_num_rows($stmt) > 0;

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $found;
}

function saveApplicantDecision($participantId, $studyId, $status, $remarks) {
	$conn = getConnection();
	if (!$conn) {
		return false;
	}

	$sql = "UPDATE " . APPLICATIONS_TABLE . " SET status = ?, researcher_remarks = ? WHERE participant_id = ? AND study_id = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "ssii", $status, $remarks, $participantId, $studyId);
	$isSaved = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $isSaved;
}

function getRecentApplications($search = "") {
	$conn = getConnection();
	if (!$conn) {
		return [];
	}

	$like = "%" . $search . "%";
	$sql = "SELECT id, study_id, participant_id, status, applied_at FROM " . APPLICATIONS_TABLE . "
	WHERE CAST(participant_id AS CHAR) LIKE ? OR CAST(study_id AS CHAR) LIKE ? OR status LIKE ?
	ORDER BY applied_at DESC LIMIT 20";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);

	$applications = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$applications[] = $row;
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $applications;
}
?>