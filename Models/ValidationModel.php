<?php
// Adnan - small checks used by my controllers (names start with "chk" so they never clash)

// Date must be a real date (YYYY-MM-DD) and today or later
function chkFutureDate($date) {
	$parsed = DateTime::createFromFormat('Y-m-d', $date);

	if (!$parsed || $parsed->format('Y-m-d') !== $date) {
		return false;
	}
	return $date >= date('Y-m-d');
}

// Phone: 7 to 15 characters, digits + - and spaces only
function chkPhone($phone) {
	return preg_match('/^[0-9+\-\s]{7,15}$/', $phone) === 1;
}

// Is this study id one of the studies in the list?
function chkStudyInList($studyId, $studies) {
	foreach ($studies as $study) {
		if ((int)$study['id'] === (int)$studyId) {
			return true;
		}
	}
	return false;
}
