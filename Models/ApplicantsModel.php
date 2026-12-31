<?php

require_once __DIR__ . "/DB_connection.php";

function applicationExists($participantId, $studyId) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $participantId = (int) $participantId;
    $studyId = (int) $studyId;

    $sql = "SELECT id FROM applications WHERE participant_id=$participantId AND study_id=$studyId";
    $result = mysqli_query($conn, $sql);

    $found = $result && mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $found;
}

function saveApplicantDecision($participantId, $studyId, $status, $remarks) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $participantId = (int) $participantId;
    $studyId = (int) $studyId;

    $sql = "UPDATE applications SET status='$status', researcher_remarks='$remarks' WHERE participant_id=$participantId AND study_id=$studyId";
    $isSaved = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $isSaved;
}

function getRecentApplications($search = "") {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }


    $sql = "SELECT id, study_id, participant_id, status, applied_at FROM applications
    WHERE participant_id LIKE '%$search%' OR study_id LIKE '%$search%' OR status LIKE '%$search%'
    ORDER BY applied_at DESC LIMIT 20";
    $result = mysqli_query($conn, $sql);

    $applications = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row =$result) {
            $applications[] = $row;
        }
    }

    mysqli_close($conn);
    return $applications;
}
?>