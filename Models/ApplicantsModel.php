<?php
// Applications are in apply_studies (it keeps the study title, so we join studies by title)
require_once __DIR__ . "/db.php";

function applicationExists($participantId, $studyId) {
    $conn = getConnection();
    $participantId = (int) $participantId;
    $studyId = (int) $studyId;

    $sql = "SELECT a.id FROM apply_studies a
    JOIN studies s ON s.title = a.title
    WHERE a.participant_id=$participantId AND s.id=$studyId AND a.is_withdrawn=0";
    $result = mysqli_query($conn, $sql);

    $found = $result && mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $found;
}

function saveApplicantDecision($participantId, $studyId, $status, $remarks, $reviewerId) {
    $conn = getConnection();
    $participantId = (int) $participantId;
    $studyId = (int) $studyId;

    $result = mysqli_query($conn, "SELECT a.id FROM apply_studies a
    JOIN studies s ON s.title = a.title
    WHERE a.participant_id=$participantId AND s.id=$studyId AND a.is_withdrawn=0 LIMIT 1");
    $application = $result ? mysqli_fetch_assoc($result) : null;

    $isSaved = false;
    if ($application) {
        $applicationId = (int) $application['id'];

        $stmt = mysqli_prepare($conn, "UPDATE apply_studies SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $applicationId);
        $isSaved = mysqli_stmt_execute($stmt);

        $stmt = mysqli_prepare($conn, "INSERT INTO application_reviews (application_id, reviewer_id, reviewer_role, decision, remarks)
        VALUES (?, ?, 'researcher', ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiss", $applicationId, $reviewerId, $status, $remarks);
        $isSaved = mysqli_stmt_execute($stmt) && $isSaved;
    }

    mysqli_close($conn);
    return $isSaved;
}

function getRecentApplications($search = "") {
    $conn = getConnection();
    $search = mysqli_real_escape_string($conn, $search);

    $sql = "SELECT a.id, s.id AS study_id, a.participant_id, a.status, a.applied_date AS applied_at
    FROM apply_studies a
    LEFT JOIN studies s ON s.title = a.title
    WHERE a.is_withdrawn = 0
    AND (a.participant_id LIKE '%$search%' OR s.id LIKE '%$search%' OR a.status LIKE '%$search%')
    ORDER BY a.applied_date DESC, a.id DESC LIMIT 20";
    $result = mysqli_query($conn, $sql);

    $applications = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];

    mysqli_close($conn);
    return $applications;
}
?>
