
<?php

require_once __DIR__ . '/db.php';

function studyFileGetAll() {

    $file = __DIR__ . '/../data/studies.txt';

    if (!file_exists($file)) {
        return array();
    }

    $data = file_get_contents($file);

    if ($data === false || trim($data) === '') {
        return array();
    }

    $studies = json_decode($data, true);

    if (is_array($studies)) {

        if (isset($studies['title'])) {
            return array($studies);
        }

        return $studies;
    }

    $studies = array();

    $lines = explode("\n", $data);

    foreach ($lines as $line) {

        $study = json_decode(trim($line), true);

        if (is_array($study)) {
            $studies[] = $study;
        }
    }

    return $studies;
}


function studyFileSaveAll($studies) {

    $file = __DIR__ . '/../data/studies.txt';

    $json = json_encode(array_values($studies), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        return false;
    }

    return file_put_contents($file, $json, LOCK_EX) !== false;
}


function studySave($d) {

    $conn = getConnection();

    $dates = date('j M Y', strtotime($d['start'])) . ' – ' . date('j M Y', strtotime($d['end']));

    $participants = (int)$d['participants'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO studies
        (category, `mode`, title, description, researcher, duration, reward, dates, location,
        status, eligibility, participants, start_date, end_date, contact_email, approval, submitted)
        VALUES (?, 'In person', ?, ?, ?, ?, ?, ?, ?, 'Recruiting participants', ?, ?, ?, ?, ?, 'pending', 1)"
    );

    if (!$stmt) {
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssisss",
        $d['category'],
        $d['title'],
        $d['summary'],
        $d['lead'],
        $d['time'],
        $d['compensation'],
        $dates,
        $d['location'],
        $d['eligibility'],
        $participants,
        $d['start'],
        $d['end'],
        $d['contact']
    );

    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return false;
    }

    $studyId = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    $studies = studyFileGetAll();

    $studies[] = array(
        'id' => $studyId,
        'title' => $d['title'],
        'category' => $d['category'],
        'summary' => $d['summary'],
        'eligibility' => $d['eligibility'],
        'time' => $d['time'],
        'participants' => $participants,
        'compensation' => $d['compensation'],
        'location' => $d['location'],
        'start' => $d['start'],
        'end' => $d['end'],
        'lead' => $d['lead'],
        'contact' => $d['contact'],
        'ethics' => $d['ethics']
    );

    $saved = studyFileSaveAll($studies);

    if (!$saved) {

        $deleteStmt = mysqli_prepare($conn, "DELETE FROM studies WHERE id = ?");

        mysqli_stmt_bind_param($deleteStmt, "i", $studyId);

        mysqli_stmt_execute($deleteStmt);

        mysqli_stmt_close($deleteStmt);
    }

    mysqli_close($conn);

    return $saved;
}


function studyGetSubmitted() {

    $conn = getConnection();

    $result = mysqli_query(
        $conn,
        "SELECT id, title, category, duration, location, approval
        FROM studies
        WHERE submitted = 1
        ORDER BY id DESC"
    );

    if (!$result) {
        mysqli_close($conn);
        return array();
    }

    $studies = mysqli_fetch_all($result, MYSQLI_ASSOC);

    mysqli_close($conn);

    return $studies;
}



function studyDelete($id) {

    $conn = getConnection();

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM studies WHERE id = ? AND submitted = 1"
    );

    if (!$stmt) {
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    $result = mysqli_stmt_execute($stmt);

    $deleted = mysqli_stmt_affected_rows($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$result || $deleted === 0) {
        return false;
    }

    $studies = studyFileGetAll();

    foreach ($studies as $key => $study) {

        if (isset($study['id']) && (int)$study['id'] === (int)$id) {
            unset($studies[$key]);
        }
    }

    return studyFileSaveAll($studies);
}



function researcherGetById($id) {

    $conn = getConnection();

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id, name, email, university, department
        FROM researchers
        WHERE id = ?"
    );

    if (!$stmt) {
        mysqli_close($conn);
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $researcher = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    return $researcher;
}

?>
