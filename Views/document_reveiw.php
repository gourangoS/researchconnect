<?php
    session_start();
    $documents = $_SESSION['documents'] ?? [];
    $search = $_SESSION['documentSearch'] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Document Review - ResearchConnect</title>
    <link rel="stylesheet" href="study_approval.css">
</head>

<body class="review-page">

    <header id="reviewHeader">
        <div id="headerIcon">📄</div>
        <div>
            <h1 id="reviewHeading">Document Review</h1>
            <p id="reviewDescription">
                Review uploaded research documents.
            </p>
        </div>
    </header>

    <main id="reviewMain">

        <form id="reviewForm" action="../Controllers/DocumentReveiwController.php" method="post" onsubmit="return document_review_validation()" novalidate>

            <div id="formHeader">
                <h2>Document Review Form</h2>
                <p>Review uploaded research documents</p>
            </div>

            <div id="formBody">

                <span style="color:green;"><?php echo $_SESSION['reviewSuccessMsg'] ?? ""; ?></span>
                <span style="color:red;"><?php echo $_SESSION['reviewGlobalErrMsg'] ?? ""; ?></span>

                <div class="field">
                    <label for="review_document_id">Document ID<span class="star">*</span></label>
                    <input type="text" id="review_document_id" name="document_id" placeholder="Enter Document ID" value="<?php echo $_SESSION['oldReviewDocumentId'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['reviewDocumentIdErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="review_study_id">Study ID<span class="star">*</span></label>
                    <input type="text" id="review_study_id" name="study_id" placeholder="Enter Study ID" value="<?php echo $_SESSION['oldReviewStudyId'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['reviewStudyIdErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="reviewer_name">Reviewer Name<span class="star">*</span></label>
                    <input type="text" id="reviewer_name" name="reviewer_name" placeholder="Enter Reviewer Name" value="<?php echo $_SESSION['oldReviewerName'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['reviewerNameErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="review_status">Review Status<span class="star">*</span></label>
                    <select id="review_status" name="review_status">
                        <option value="">Select Status</option>
                        <option value="Pending" <?php echo (($_SESSION['oldReviewStatus'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo (($_SESSION['oldReviewStatus'] ?? '') === 'Approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="Rejected" <?php echo (($_SESSION['oldReviewStatus'] ?? '') === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <span style="color:red;"><?php echo $_SESSION['reviewStatusErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="review_feedback">Feedback</label>
                    <textarea id="review_feedback" name="review_feedback" rows="5" placeholder="Enter your feedback here..."><?php echo $_SESSION['oldReviewFeedback'] ?? ''; ?></textarea>
                    <span style="color:red;"><?php echo $_SESSION['reviewFeedbackErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <input type="submit" value="➤  Submit Review" id="reviewButton">
                </div>

            </div>
        </form>

        <div id="documentBox">

            <div id="documentHeader">
                <h2 id="documentTitle">Uploaded Documents</h2>

                <form id="searchForm" action="../Controllers/DocumentReviewIndexController.php" method="post">
                    <input type="text" id="searchBox" name="search" placeholder="🔍 Search..." value="<?php echo $search; ?>">
                    <input type="submit" id="filterButton" value="⏷ Filter">
                </form>
            </div>

            <div id="documentBody">

                <div id="tableWrap">
                    <table id="documentTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Document Title</th>
                                <th>Study ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($documents) === 0) { ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">No documents found</td>
                            </tr>
                            <?php } ?>

                            <?php $count = 1; ?>
                            <?php foreach ($documents as $document) { ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo htmlspecialchars($document['document_title']); ?></td>
                                <td><?php echo $document['study_id']; ?></td>
                                <td><span class="status<?php echo str_replace(' ', '', $document['status']); ?>"><?php echo htmlspecialchars($document['status']); ?></span></td>
                                <td><?php echo date("M d, Y", strtotime($document['uploaded_at'])); ?></td>
                                <td><a class="viewButton" href="#">View</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <p id="reviewInstruction">
                    ⓘ Only verified and complete research documents should be approved.
                </p>

            </div>
        </div>

    </main>

    <script src="script.js"></script>

</body>

</html>