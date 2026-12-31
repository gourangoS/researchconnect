<?php

require_once __DIR__ . "/DB_connection.php";

function studyExists($studyId) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $studyId = (int) $studyId;

    $sql = "SELECT id FROM studies WHERE id=$studyId";
    $result = mysqli_query($conn, $sql);

    $found = $result && mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $found;
}

function saveStudyApproval($studyId, $studyTitle, $researcherName, $decision, $comments) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $studyId = (int) $studyId;
    $approval = strtolower($decision);

    $sql = "UPDATE studies SET approval='$approval', admin_comments='$comments' WHERE id=$studyId";
    $isSaved = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $isSaved;
}

function getPendingStudies($search = "") {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }

    $sql = "SELECT id AS study_id,
        lead_researcher AS researcher_name,
        title,
        CONCAT(UPPER(LEFT(approval, 1)), SUBSTRING(approval, 2)) AS status,
        created_at AS submitted_on
    FROM studies
    WHERE LOWER(approval)='pending' AND (title LIKE '%$search%' OR id LIKE '%$search%')
    ORDER BY created_at DESC LIMIT 20";
    $result = mysqli_query($conn, $sql);

    $studies = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $studies[] = $row;
        }
    }

    mysqli_close($conn);
    return $studies;
}
?>