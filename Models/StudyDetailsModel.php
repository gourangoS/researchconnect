<?php
// Adnan - Study details model (tables used: studies, study_coresearchers)
require_once __DIR__ . '/db.php';

// id + title of every study that has a title (used for dropdowns and the study tabs)
function sdGetStudyList() {
	$conn = getConnection();

	$result = mysqli_query($conn, "SELECT id, title FROM studies WHERE title <> '' ORDER BY title");
	$studies = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$studies[] = $row;
	}

	mysqli_close($conn);
	return $studies;
}

// All details of one study
function sdGetStudy($id) {
	$conn = getConnection();

	$sql = "SELECT id, title, category, description, eligibility, duration, participants_needed,
	               compensation, location, mode, start_date, end_date, lead_researcher, approval
	        FROM studies WHERE id = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "i", $id);
	mysqli_stmt_execute($stmt);
	$study = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $study ? $study : null;
}

// Co-researchers working on one study
function sdGetTeam($studyId) {
	$conn = getConnection();

	$sql = "SELECT name, email, access_level FROM study_coresearchers WHERE study_id = ? ORDER BY name";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "i", $studyId);
	mysqli_stmt_execute($stmt);
	$result = mysqli_stmt_get_result($stmt);

	$team = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$team[] = $row;
	}

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $team;
}
