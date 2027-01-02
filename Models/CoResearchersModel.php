<?php
// Adnan - Co-researchers model (tables used: study_coresearchers + studies)
// CRUD: Create (coAdd), Read (coGetAll), Update (coChangeAccess), Delete (coDelete)
require_once __DIR__ . '/db.php';

// READ: every co-researcher with the title of their study (JOIN)
function coGetAll() {
	$conn = getConnection();

	$sql = "SELECT c.id, c.name, c.email, c.access_level, c.added_by, c.study_id, s.title AS study_title
	        FROM study_coresearchers c
	        LEFT JOIN studies s ON s.id = c.study_id
	        ORDER BY c.id DESC";
	$result = mysqli_query($conn, $sql);

	$people = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$people[] = $row;
	}

	mysqli_close($conn);
	return $people;
}

// READ: one co-researcher
function coFind($id) {
	$conn = getConnection();

	$stmt = mysqli_prepare($conn, "SELECT id, name, email, study_id, access_level FROM study_coresearchers WHERE id = ?");
	mysqli_stmt_bind_param($stmt, "i", $id);
	mysqli_stmt_execute($stmt);
	$person = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $person ? $person : null;
}

// READ: is this person already on this study? ($exceptId lets us skip the row we are editing)
function coAlreadyOnStudy($email, $studyId, $exceptId) {
	$conn = getConnection();

	$sql = "SELECT id FROM study_coresearchers WHERE email = ? AND study_id = ? AND id <> ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "sii", $email, $studyId, $exceptId);
	mysqli_stmt_execute($stmt);
	mysqli_stmt_store_result($stmt);
	$found = mysqli_stmt_num_rows($stmt) > 0;

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $found;
}

// READ: how many co-researchers
function coCount() {
	$conn = getConnection();
	$result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM study_coresearchers");
	$row = mysqli_fetch_assoc($result);
	mysqli_close($conn);
	return (int)$row['total'];
}

// CREATE: add a co-researcher to a study
function coAdd($studyId, $name, $email, $note, $addedBy) {
	$conn = getConnection();

	$sql = "INSERT INTO study_coresearchers (study_id, name, email, note, added_by) VALUES (?, ?, ?, ?, ?)";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "isssi", $studyId, $name, $email, $note, $addedBy);
	$saved = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $saved;
}

// UPDATE: change the study and the access level (and keep the reason)
function coChangeAccess($id, $studyId, $accessLevel, $reason) {
	$conn = getConnection();

	$sql = "UPDATE study_coresearchers SET study_id = ?, access_level = ?, change_reason = ? WHERE id = ?";
	$stmt = mysqli_prepare($conn, $sql);
	mysqli_stmt_bind_param($stmt, "issi", $studyId, $accessLevel, $reason, $id);
	$saved = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $saved;
}

// DELETE: remove a co-researcher
function coDelete($id) {
	$conn = getConnection();

	$stmt = mysqli_prepare($conn, "DELETE FROM study_coresearchers WHERE id = ?");
	mysqli_stmt_bind_param($stmt, "i", $id);
	$deleted = mysqli_stmt_execute($stmt);

	mysqli_stmt_close($stmt);
	mysqli_close($conn);
	return $deleted;
}
