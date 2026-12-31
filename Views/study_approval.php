<?php 
session_start();
$studies = $_SESSION['studies'] ?? [];
$search = $_SESSION['studySearch'] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <title>Study Approval - ResearchConnect</title>
    <link rel="stylesheet" href="study_approval.css">
</head>
<body class="approval-page">

    <header id="approvalHeader">
        <div id="headerLeft">
            <div id="headerIcon">🏛</div>
            <div>
                <h1 id="approvalHeading">Study Approval Form</h1>
                <p id="approvalDescription">
                    Review submitted studies and make an approval decision.
                </p>
            </div>
        </div>

        <div id="adminBox">
            <div id="adminAvatar"></div>
            <div>
                <strong>Admin</strong><br>
                <span>Institutional</span>
            </div>
        </div>
    </header>

    <main id="approvalMain">

        <form id="approvalForm" action="../Controllers/StudyApprovalController.php" method="post" onsubmit="return study_approval_validation()" novalidate>

            <div id="formHeader">
                <h2>Study Approval Decision Form</h2>
                <p>Process research application approval</p>
            </div>

            <div id="formBody">

                <span style="color:green;"><?php echo $_SESSION['successMsg'] ?? ""; ?></span>
                <span style="color:red;"><?php echo $_SESSION['globalErrMsg'] ?? ""; ?></span>

                <div class="field">
                    <label for="approval_study_id">Study ID<span class="star">*</span></label>
                    <input type="text" id="approval_study_id" name="study_id" placeholder="Study ID" value="<?php echo $_SESSION['oldStudyId'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['studyIdErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="approval_study_title">Study Title<span class="star">*</span></label>
                    <input type="text" id="approval_study_title" name="study_title" value="<?php echo $_SESSION['oldStudyTitle'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['studyTitleErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="researcher_name">Researcher Name<span class="star">*</span></label>
                    <input type="text" id="researcher_name" name="researcher_name" value="<?php echo $_SESSION['oldResearcherName'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['researcherNameErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="approval_decision">Approval Decision<span class="star">*</span></label>
                    <select id="approval_decision" name="approval_decision">
                        <option value="">Select Decision</option>
                        <option value="Pending" <?php echo (($_SESSION['oldDecision'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo (($_SESSION['oldDecision'] ?? '') === 'Approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="Rejected" <?php echo (($_SESSION['oldDecision'] ?? '') === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <span style="color:red;"><?php echo $_SESSION['decisionErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="admin_comments">Admin Comments</label>
                    <textarea id="admin_comments" name="admin_comments" rows="4"><?php echo $_SESSION['oldComments'] ?? ''; ?></textarea>
                    <span style="color:red;"><?php echo $_SESSION['commentsErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <input type="submit" value="➤  Submit Approval" id="approvalButton">
                </div>

            </div>
        </form>

        <div id="pendingBox">

            <div id="pendingHeader">
                <h2 id="pendingTitle">Pending Studies</h2>
                <span id="pendingCount"><?php echo count($studies); ?> Pending</span>
            </div>

            <div id="pendingBody">

                <div id="pendingToolbar">
                    <form id="searchForm" action="../Controllers/StudyApprovalIndexController.php" method="post">
                        <input type="text" id="searchBox" name="search" placeholder="🔍 Search by title..." value="<?php echo $search; ?>">
                        <input type="submit" id="filterButton" value="⏷ Filter">
                    </form>

                    <div id="sortButtons">
                        <button type="button" class="sortButton">⇅</button>
                        <button type="button" class="sortButton">↧</button>
                    </div>
                </div>

                <div id="tableWrap">
                    <table id="pendingTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Study ID</th>
                                <th>Researcher</th>
                                <th>Study Title</th>
                                <th>Status</th>
                                <th>Submitted On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($studies) === 0) { ?>
                            <tr>
                                <td colspan="7" style="text-align:center;">No pending studies found</td>
                            </tr>
                            <?php } ?>

                            <?php $count = 1; ?>
                            <?php foreach ($studies as $study) { ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo $study['study_id']; ?></td>
                                <td><?php echo htmlspecialchars($study['researcher_name']); ?></td>
                                <td><?php echo htmlspecialchars($study['title']); ?></td>
                                <td><span class="status<?php echo htmlspecialchars($study['status']); ?>"><?php echo htmlspecialchars($study['status']); ?></span></td>
                                <td><?php echo date("M d, Y", strtotime($study['submitted_on'])); ?></td>
                                <td><a class="viewButton" href="#">View</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <p id="approvalInstruction">
                    ⓘ Only valid and appropriate research studies should be approved.
                </p>

            </div>
        </div>

    </main>

    <script src="script.js"></script>

</body>

</html>