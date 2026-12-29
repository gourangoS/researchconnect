<?php
    session_start();
    $applications = $_SESSION['applications'] ?? [];
    $search = $_SESSION['applicationSearch'] ?? "";
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Applicant Decision - ResearchConnect</title>
    <link rel="stylesheet" href="study_approval.css">
</head>

<body class="applicant-page">

    <header id="applicantHeader">
        <div id="headerIcon">👥</div>
        <div>
            <h1 id="applicantHeading">Applicant Decision</h1>
            <p id="applicantDescription">
                Review and take action on applicant requests.
            </p>
        </div>
    </header>

    <main id="applicantMain">

        <form id="applicantForm" action="../Controllers/ApplicantsController.php" method="post" onsubmit="return applicant_validation()" novalidate>

            <div id="formHeader">
                <h2>Applicant Decision Form</h2>
                <p>Review and take action on applicant requests</p>
            </div>

            <div id="formBody">

                <span style="color:green;"><?php echo $_SESSION['applicantSuccessMsg'] ?? ""; ?></span>
                <span style="color:red;"><?php echo $_SESSION['applicantGlobalErrMsg'] ?? ""; ?></span>

                <div class="field">
                    <label for="applicant_id">Applicant ID<span class="star">*</span></label>
                    <input type="text" id="applicant_id" name="applicant_id" placeholder="Enter Applicant ID" value="<?php echo $_SESSION['oldApplicantId'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['applicantIdErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="study_id">Study ID<span class="star">*</span></label>
                    <input type="text" id="study_id" name="study_id" placeholder="Enter Study ID" value="<?php echo $_SESSION['oldApplicantStudyId'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['applicantStudyIdErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="applicant_name">Applicant Name<span class="star">*</span></label>
                    <input type="text" id="applicant_name" name="applicant_name" placeholder="Enter Applicant Name" value="<?php echo $_SESSION['oldApplicantName'] ?? ''; ?>">
                    <span style="color:red;"><?php echo $_SESSION['applicantNameErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="application_status">Decision<span class="star">*</span></label>
                    <select id="application_status" name="application_status">
                        <option value="">Select Decision</option>
                        <option value="Pending" <?php echo (($_SESSION['oldApplicantStatus'] ?? '') === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Accepted" <?php echo (($_SESSION['oldApplicantStatus'] ?? '') === 'Accepted') ? 'selected' : ''; ?>>Accepted</option>
                        <option value="Rejected" <?php echo (($_SESSION['oldApplicantStatus'] ?? '') === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                    </select>
                    <span style="color:red;"><?php echo $_SESSION['applicantStatusErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <label for="researcher_remarks">Researcher Remarks</label>
                    <textarea id="researcher_remarks" name="researcher_remarks" rows="4" placeholder="Enter your remarks here..."><?php echo $_SESSION['oldApplicantRemarks'] ?? ''; ?></textarea>
                    <span style="color:red;"><?php echo $_SESSION['applicantRemarksErrMsg'] ?? ""; ?></span>
                </div>

                <div class="field">
                    <input type="submit" value="✓  Submit Decision" id="applicantButton">
                </div>

            </div>
        </form>

        <div id="applicationBox">

            <div id="applicationHeader">
                <h2 id="applicationTitle">Recent Applications</h2>

                <form id="searchForm" action="../Controllers/ApplicantsIndexController.php" method="post">
                    <input type="text" id="searchBox" name="search" placeholder="🔍 Search..." value="<?php echo $search; ?>">
                    <input type="submit" id="filterButton" value="⏷ Filter">
                </form>
            </div>

            <div id="applicationBody">

                <div id="tableWrap">
                    <table id="applicationTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Applicant ID</th>
                                <th>Study ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($applications) === 0) { ?>
                            <tr>
                                <td colspan="6" style="text-align:center;">No applications found</td>
                            </tr>
                            <?php } ?>
                            <?php $count = 1; foreach ($applications as $application) { ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo $application['participant_id']; ?></td>
                                <td><?php echo $application['study_id']; ?></td>
                                <td><span class="status<?php echo htmlspecialchars($application['status']); ?>"><?php echo htmlspecialchars($application['status']); ?></span></td>
                                <td><?php echo date("M d, Y", strtotime($application['applied_at'])); ?></td>
                                <td><a class="viewButton" href="#">View</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <p id="applicantInstruction">
                    ⓘ Only verified and eligible applicants should be approved.
                </p>

            </div>
        </div>

    </main>

    <script src="script.js"></script>

</body>

</html>