<?php
require_once __DIR__ . '/Database.php';

function searchStudies($q, $approval) {
	$sql = "SELECT s.id, s.title, s.lead_researcher, s.participants_needed, s.approval,
		(SELECT COUNT(*) FROM applications a WHERE a.study_id = s.id AND a.status = 'Accepted') AS accepted
		FROM studies s WHERE s.title <> '' AND s.title LIKE ?";
	$params = ["%$q%"];
	if (in_array($approval, ['pending', 'approved', 'rejected'])) {
		$sql .= " AND s.approval = ?";
		$params[] = $approval;
	}
	$stmt = getPdo()->prepare($sql . " ORDER BY s.id DESC");
	$stmt->execute($params);
	return $stmt->fetchAll();
}

function getStudyTitle($id) {
	$stmt = getPdo()->prepare("SELECT title FROM studies WHERE id = ?");
	$stmt->execute([$id]);
	return $stmt->fetchColumn();
}

function getPendingStudies() {
	return getPdo()->query("SELECT id, title, lead_researcher, created_at FROM studies WHERE approval = 'pending' ORDER BY created_at DESC")->fetchAll();
}

function setStudyApproval($id, $approval) {
	getPdo()->prepare("UPDATE studies SET approval = ? WHERE id = ?")->execute([$approval, $id]);
}

function countStudies($approval) {
	$stmt = getPdo()->prepare("SELECT COUNT(*) FROM studies WHERE approval = ?");
	$stmt->execute([$approval]);
	return (int)$stmt->fetchColumn();
}

function countApplications() {
	return (int)getPdo()->query("SELECT COUNT(*) FROM applications")->fetchColumn();
}
