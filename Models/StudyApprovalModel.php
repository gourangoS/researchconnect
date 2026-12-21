<?php 

require_once __DIR__ . "/DB_connection.php";

function studyExists($studyId) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $sql = "SELECT id FROM studies WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $studyId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $found = mysqli_stmt_num_rows($stmt) > 0;

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function saveStudyApproval($studyId, $studyTitle, $researcherName, $decision, $comments) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $approval = strtolower($decision);

    $sql = "UPDATE studies SET approval = ?, admin_comments = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $approval, $comments, $studyId);
    $isSaved = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $isSaved;
}

function getPendingStudies($search = "") {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }

    $like = "%" . $search . "%";
    $sql = "SELECT id AS study_id,
                   lead_researcher AS researcher_name,
                   title,
                   CONCAT(UPPER(LEFT(approval, 1)), SUBSTRING(approval, 2)) AS status,
                   created_at AS submitted_on
            FROM studies
            WHERE LOWER(approval) = 'pending' AND (title LIKE ? OR CAST(id AS CHAR) LIKE ?)
            ORDER BY created_at DESC LIMIT 20";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $studies = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $studies[] = $row;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $studies;
}
?>