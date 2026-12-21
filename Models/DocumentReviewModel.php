<?php 

require_once __DIR__ . "/DB_Connection.php";

define("DOCUMENTS_TABLE", "studydocuments");

function documentExists($documentId, $studyId) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $sql = "SELECT id FROM " . DOCUMENTS_TABLE . " WHERE id = ? AND study_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $documentId, $studyId);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    $found = mysqli_stmt_num_rows($stmt) > 0;

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $found;
}

function saveDocumentReview($documentId, $studyId, $reviewerName, $status, $feedback) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $sql = "UPDATE " . DOCUMENTS_TABLE . " SET status = ?, feedback = ? WHERE id = ? AND study_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssii", $status, $feedback, $documentId, $studyId);
    $isSaved = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $isSaved;
}

function getUploadedDocuments($search = "") {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }

    $like = "%" . $search . "%";
    $sql = "SELECT id, study_id, document_title, status, uploaded_at FROM " . DOCUMENTS_TABLE . "
            WHERE document_title LIKE ? OR status LIKE ?
            ORDER BY uploaded_at DESC LIMIT 20";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $documents = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $documents[] = $row;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $documents;
}
?>