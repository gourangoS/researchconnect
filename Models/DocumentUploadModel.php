<?php 

require_once __DIR__ . "/DB_Connection.php";

function moveUploadedDocument($tmpName, $fileExtension) {
    $uploadFolder = __DIR__ . "/../Uploads/";

    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0777, true);
    }

    $newName = time() . "_" . uniqid() . "." . $fileExtension;

    if (move_uploaded_file($tmpName, $uploadFolder . $newName)) {
        return "Uploads/" . $newName;
    }
    return false;
}

function saveDocument($studyId, $uploadedById, $title, $type, $description, $filePath) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    $sql = "INSERT INTO studydocuments (study_id, uploaded_by_id, document_title, document_description, doc_type, file_path, status, uploaded_at)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iissss", $studyId, $uploadedById, $title, $description, $type, $filePath);
    $isSaved = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $isSaved;
}
?>