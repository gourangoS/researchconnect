<?php
require_once __DIR__ . '/db.php';

function getParticipant()
{
    $conn = getConnection();

    $sql = "SELECT id, name, role
            FROM participants
            WHERE name = 'Sabbir Hossain'
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        die('Participant query failed: ' . mysqli_error($conn));
    }

    $participant = mysqli_fetch_assoc($result);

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
        die('Application query failed: ' . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "i", $participantId);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $applications = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $row['applied'] = date('d M Y', strtotime($row['applied_date']));
        $applications[] = $row;
    }

    $dataDir = __DIR__ . '/../data';

    if (!is_dir($dataDir)) {
        mkdir($dataDir, 0777, true);
    }

    file_put_contents(
        $dataDir . '/applications.json',
        json_encode($applications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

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
        die('Pending application query failed: ' . mysqli_error($conn));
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

        mysqli_stmt_bind_param($checkStmt, "ii", $applicationId, $participantId);
        mysqli_stmt_execute($checkStmt);

        $result = mysqli_stmt_get_result($checkStmt);
        $application = mysqli_fetch_assoc($result);

        mysqli_stmt_close($checkStmt);

        if (!$application) {
            mysqli_rollback($conn);
            mysqli_close($conn);
            return false;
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

        mysqli_stmt_bind_param($updateStmt, "ii", $applicationId, $participantId);
        mysqli_stmt_execute($updateStmt);

        if (mysqli_stmt_affected_rows($updateStmt) !== 1) {
            mysqli_stmt_close($updateStmt);
            mysqli_rollback($conn);
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_close($updateStmt);

        $insertSql = "INSERT INTO withdrawal_requests
                      (participant_id, application_id, study_title, reason, comments)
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

        mysqli_commit($conn);
        mysqli_close($conn);

        $withdrawal = [
            'participant_id' => $participantId,
            'application_id' => $applicationId,
            'study' => $application['title'],
            'reason' => $data['reason'],
            'comments' => $data['comments'],
            'time' => date('Y-m-d H:i:s')
        ];

        $dataDir = __DIR__ . '/../data';

        if (!is_dir($dataDir)) {
            mkdir($dataDir, 0777, true);
        }

        file_put_contents(
            $dataDir . '/withdrawals.json',
            json_encode($withdrawal, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        return true;

    } catch (Throwable $e) {
        mysqli_rollback($conn);
        mysqli_close($conn);
        return false;
    }
}
?>