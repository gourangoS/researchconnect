<?php
    session_start();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Document Upload - ResearchConnect</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="upload-page">

    <h1 id="uploadHeading">Study Document Upload</h1>

    <p id="uploadDescription">
        Upload your research documents for the selected study.
    </p>

    <form id="uploadForm" action="../Controllers/DocumentUploadController.php" method="post" enctype="multipart/form-data" onsubmit="return document_upload_validation()" novalidate> <!-- onsubmit="return document_upload_validation()"-->

        <span style="color:green;"><?php echo $_SESSION['uploadSuccessMsg'] ?? ""; ?></span>
        <span style="color:red;"><?php echo $_SESSION['uploadGlobalErrMsg'] ?? ""; ?></span>

        <div class="field">
            <label for="upload_study_id">Study ID*:</label>
            <br><br>
            <input type="text" id="upload_study_id" name="study_id" value="<?php echo $_SESSION['oldUploadStudyId'] ?? ''; ?>">
            <span style="color:red;"><?php echo $_SESSION['uploadStudyIdErrMsg'] ?? ""; ?></span>
            <br><br>
        </div>

        <div class="field">
            <label for="document_title">Document Title*:</label>
            <br><br>
            <input type="text" id="document_title" name="document_title" value="<?php echo $_SESSION['oldUploadTitle'] ?? ''; ?>">
            <span style="color:red;"><?php echo $_SESSION['uploadTitleErrMsg'] ?? ""; ?></span>
            <br><br>
        </div>

        <div class="field">
            <label for="document_type">Document Type*:</label>
            <br><br>

            <select id="document_type" name="document_type">
                <option value="">Select Document Type</option>
                <option value="Abstract" <?php echo (($_SESSION['oldUploadType'] ?? '') === 'Abstract') ? 'selected' : ''; ?>>Abstract</option>
                <option value="Reference Paper" <?php echo (($_SESSION['oldUploadType'] ?? '') === 'Reference Paper') ? 'selected' : ''; ?>>Reference Paper</option>
                <option value="Other" <?php echo (($_SESSION['oldUploadType'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
            <span style="color:red;"><?php echo $_SESSION['uploadTypeErrMsg'] ?? ""; ?></span>

            <br><br>
        </div>

        <div class="field">
            <label for="document_description">Document Description:</label>
            <br><br>
            <input type="text" id="document_description" name="document_description" value="<?php echo $_SESSION['oldUploadDescription'] ?? ''; ?>">
            <span style="color:red;"><?php echo $_SESSION['uploadDescriptionErrMsg'] ?? ""; ?></span>
            <br><br>
        </div>

        <div class="field">
            <label for="document_file">Upload File*:</label>
            <br><br>
            <input type="file" id="document_file" name="document_file">
            <span style="color:red;"><?php echo $_SESSION['uploadFileErrMsg'] ?? ""; ?></span>
            <br><br>
        </div>

        <div class="field">
            <input type="submit" value="Upload Document" id="uploadButton">
            <br><br>
        </div>

    </form>

    <p id="uploadInstruction">
        Supported document types include Abstract, Reference Paper and Other.
    </p>
    <script src="script.js?v=<?php echo time(); ?>"></script>

</body>
</html>