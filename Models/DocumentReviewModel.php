<?php

require_once __DIR__ . "/DB_Connection.php";

function documentExists($documentId, $studyId) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $documentId = (int) $documentId;
    $studyId = (int) $studyId;

    $sql = "SELECT id FROM studydocuments WHERE id=$documentId AND study_id=$studyId";
    $result = mysqli_query($conn, $sql);

    $found = $result && mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $found;
}

function saveDocumentReview($documentId, $studyId, $reviewerName, $status, $feedback) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $documentId = (int) $documentId;
    $studyId = (int) $studyId;
   

    $sql = "UPDATE studydocuments SET status='$status', feedback='$feedback' WHERE id=$documentId AND study_id=$studyId";
    $isSaved = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $isSaved;
}

function getUploadedDocuments($search = "") {
    $conn = getConnection();
    if (!$conn) {
        return [];
    }


    $sql = "SELECT id, study_id, document_title, status, uploaded_at FROM studydocuments
    WHERE document_title LIKE '%$search%' OR status LIKE '%$search%'
    ORDER BY uploaded_at DESC LIMIT 20";
    $result = mysqli_query($conn, $sql);

    $documents = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row =$result) {
            $documents[] = $row;
        }
    }

    mysqli_close($conn);
    return $documents;
}
?>