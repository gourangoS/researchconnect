<?php
require_once __DIR__ . '/db.php';

// Study list for the dropdowns
function sdGetStudyList() {
	$conn = getConnection();
	$result = mysqli_query($conn, "SELECT id, title FROM studies WHERE title <> '' ORDER BY id DESC");
	$studies = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
	mysqli_close($conn);
	return $studies;
}
