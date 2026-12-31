
<?php

require_once __DIR__ . '/db.php';


function getParticipant($participantId)
{
    $conn = getConnection();

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, role
         FROM participants
         WHERE id = ?
         LIMIT 1"
    );

    if (!$stmt) {
        mysqli_close($conn);
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $participantId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $participant = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $participant;
}


function getApplications($participantId)
{
    $conn = getConnection();

    $sql = "SELECT id, title, researcher, location, study_mode,
                   applied_date, study_dates, status, note
            FROM apply_studies
            WHERE participant_id = ?
            AND is_withdrawn = 0
            ORDER BY applied_date DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        mysqli_close($conn);
        return [];
    }

    mysqli_stmt_bind_param($stmt, "i", $participantId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $applications = [];

    while ($row = mysqli_fetch_assoc($result)) {

        $row['applied'] = date(
            'd M Y',
            strtotime($row['applied_date'])
        );

        $applications[] = $row;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    $dataDir = __DIR__ . '/../data';

    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }

    $text = '';

    foreach ($applications as $application) {

        $text .= "Application ID: " . $application['id'] . PHP_EOL;
        $text .= "Participant ID: " . $participantId . PHP_EOL;
        $text .= "Study: " . $application['title'] . PHP_EOL;
        $text .= "Researcher: " . $application['researcher'] . PHP_EOL;
        $text .= "Location: " . $application['location'] . PHP_EOL;
        $text .= "Study Mode: " . $application['study_mode'] . PHP_EOL;
        $text .= "Applied Date: " . $application['applied_date'] . PHP_EOL;
        $text .= "Study Dates: " . $application['study_dates'] . PHP_EOL;
        $text .= "Status: " . $application['status'] . PHP_EOL;
        $text .= "Note: " . $application['note'] . PHP_EOL;
        $text .= "----------------------------------------" . PHP_EOL;
    }

    file_put_contents(
        $dataDir . '/applications.txt',
        $text,
        LOCK_EX
    );

    return $applications;
}


function getPendingApplications($participantId)
{
    $conn = getConnection();

    $sql = "SELECT id, title
            FROM apply_studies
            WHERE participant_id = ?
            AND status = 'Pending'
            AND is_withdrawn = 0
            ORDER BY title ASC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        mysqli_close($conn);
        return [];
    }

    mysqli_stmt_bind_param($stmt, "i", $participantId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $applications = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $applications[] = $row;
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $applications;
}


function saveWithdrawal($data, $participantId)
{
    $conn = getConnection();

    mysqli_begin_transaction($conn);

    try {

        $applicationId = (int)$data['application_id'];

        $checkSql = "SELECT id, title
                     FROM apply_studies
                     WHERE id = ?
                     AND participant_id = ?
                     AND status = 'Pending'
                     AND is_withdrawn = 0
                     LIMIT 1";

        $checkStmt = mysqli_prepare($conn, $checkSql);

        if (!$checkStmt) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $checkStmt,
            "ii",
            $applicationId,
            $participantId
        );

        mysqli_stmt_execute($checkStmt);

        $result = mysqli_stmt_get_result($checkStmt);
        $application = mysqli_fetch_assoc($result);

        mysqli_stmt_close($checkStmt);

        if (!$application) {
            throw new Exception('Application not found.');
        }


        $updateSql = "UPDATE apply_studies
                      SET is_withdrawn = 1
                      WHERE id = ?
                      AND participant_id = ?
                      AND status = 'Pending'
                      AND is_withdrawn = 0";

        $updateStmt = mysqli_prepare($conn, $updateSql);

        if (!$updateStmt) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $updateStmt,
            "ii",
            $applicationId,
            $participantId
        );

        mysqli_stmt_execute($updateStmt);

        if (mysqli_stmt_affected_rows($updateStmt) !== 1) {
            mysqli_stmt_close($updateStmt);
            throw new Exception('Withdrawal update failed.');
        }

        mysqli_stmt_close($updateStmt);


        $insertSql = "INSERT INTO withdrawal_requests
                      (participant_id, application_id, study_title,
                       reason, comments)
                      VALUES (?, ?, ?, ?, ?)";

        $insertStmt = mysqli_prepare($conn, $insertSql);

        if (!$insertStmt) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $insertStmt,
            "iisss",
            $participantId,
            $applicationId,
            $application['title'],
            $data['reason'],
            $data['comments']
        );

        if (!mysqli_stmt_execute($insertStmt)) {
            throw new Exception(mysqli_stmt_error($insertStmt));
        }

        mysqli_stmt_close($insertStmt);


        $dataDir = __DIR__ . '/../data';

        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        $text = "Participant ID: " . $participantId . PHP_EOL;
        $text .= "Application ID: " . $applicationId . PHP_EOL;
        $text .= "Study: " . $application['title'] . PHP_EOL;
        $text .= "Reason: " . $data['reason'] . PHP_EOL;
        $text .= "Comments: " . $data['comments'] . PHP_EOL;
        $text .= "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
        $text .= "----------------------------------------" . PHP_EOL;

        $fileResult = file_put_contents(
            $dataDir . '/withdrawals.txt',
            $text,
            FILE_APPEND | LOCK_EX
        );

        if ($fileResult === false) {
            throw new Exception('Could not save withdrawal file.');
        }

        mysqli_commit($conn);
        mysqli_close($conn);

        return true;

    } catch (Throwable $e) {

        mysqli_rollback($conn);
        mysqli_close($conn);

        return false;
    }
}

?>
