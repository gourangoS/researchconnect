<?php
require_once __DIR__ . '/Database.php';

function getDocumentsByStudy($studyId) {
	$stmt = getPdo()->prepare("SELECT * FROM studydocuments WHERE study_id = ? ORDER BY uploaded_at DESC");
	$stmt->execute([$studyId]);
	return $stmt->fetchAll();
}

function addDocument($studyId, $userId, $title, $desc, $type, $path) {
	getPdo()->prepare(
		"INSERT INTO studydocuments
		 (study_id, uploaded_by_id, document_title, document_description, doc_type, file_path, status, reviewer_name, feedback, uploaded_at)
		 VALUES (?, ?, ?, ?, ?, ?, 'Pending', '', '', NOW())"
	)->execute([$studyId, $userId, $title, $desc, $type, $path]);
}
