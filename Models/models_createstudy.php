<?php

require_once __DIR__ . '/db.php';


// Read all studies from TXT file
function studyFileGetAll()
{
    $file = __DIR__ . '/../data/studies.txt';

    if (!file_exists($file)) {
        return array();
    }

    $content = file_get_contents($file);

    if ($content === false || trim($content) === '') {
        return array();
    }

    // Read old JSON data for backward compatibility
    $jsonData = json_decode($content, true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($jsonData)) {

        if (isset($jsonData['title'])) {
            $jsonData = array($jsonData);
        }

        return $jsonData;
    }

    // Read new structured TXT format
    $records = explode("----------------------------------------", $content);

    $studies = array();

    foreach ($records as $record) {

        $record = trim($record);

        if ($record === '') {
            continue;
        }

        $study = array();

        foreach (explode("\n", $record) as $line) {

            $parts = explode(':', trim($line), 2);

            if (count($parts) === 2) {
                $study[$parts[0]] = trim($parts[1]);
            }
        }

        if (isset($study['Title'])) {

            $studies[] = array(
                'id' => $study['ID'] ?? 0,
                'title' => $study['Title'],
                'category' => $study['Category'] ?? '',
                'summary' => $study['Summary'] ?? '',
                'eligibility' => $study['Eligibility'] ?? '',
                'time' => $study['Duration'] ?? '',
                'participants' => $study['Participants'] ?? 0,
                'compensation' => $study['Compensation'] ?? '',
                'location' => $study['Location'] ?? '',
                'start' => $study['Start Date'] ?? '',
                'end' => $study['End Date'] ?? '',
                'lead' => $study['Researcher'] ?? '',
                'contact' => $study['Contact Email'] ?? '',
                'ethics' => $study['Ethics'] ?? ''
            );
        }
    }

    return $studies;
}


// Save all studies in structured TXT format
function studyFileSaveAll($studies)
{
    $dir = __DIR__ . '/../data';

    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        error_log('data folder create hoy nai: ' . $dir);
        return false;
    }

    $file = $dir . '/studies.txt';

    // TXT label => array key
    $fields = array(
        'ID' => 'id',
        'Title' => 'title',
        'Category' => 'category',
        'Summary' => 'summary',
        'Eligibility' => 'eligibility',
        'Duration' => 'time',
        'Participants' => 'participants',
        'Compensation' => 'compensation',
        'Location' => 'location',
        'Start Date' => 'start',
        'End Date' => 'end',
        'Researcher' => 'lead',
        'Contact Email' => 'contact',
        'Ethics' => 'ethics'
    );

    $text = '';

    foreach ($studies as $study) {

        foreach ($fields as $label => $key) {
            $value = str_replace(array("\r", "\n"), ' ', (string)($study[$key] ?? ''));
            $text .= $label . ': ' . $value . PHP_EOL;
        }

        $text .= "----------------------------------------" . PHP_EOL;
    }

    $bytes = file_put_contents($file, $text, LOCK_EX);

    error_log('TXT path: ' . $file . ' | bytes: ' . var_export($bytes, true));

    return $bytes !== false;
}


// Save new study
function studySave($d)
{
    error_log('studySave called');

    $conn = getConnection();

    $dates = date('j M Y', strtotime($d['start'])) .
        ' – ' .
        date('j M Y', strtotime($d['end']));

    $participants = (int)$d['participants'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO studies
        (category, `mode`, title, description, researcher, duration,
        reward, dates, location, status, eligibility, participants,
        start_date, end_date, contact_email, approval, submitted, researcher_id)

        VALUES
        (?, 'In person', ?, ?, ?, ?, ?, ?, ?,
        'Recruiting participants', ?, ?, ?, ?, ?, 'pending', 1, ?)"
    );

    if (!$stmt) {
        error_log('DB prepare error: ' . mysqli_error($conn));
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssisssi",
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
        $d['contact'],
        $d['researcher_id']
    );

    if (!mysqli_stmt_execute($stmt)) {
        error_log('DB insert error: ' . mysqli_stmt_error($stmt));
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        return false;
    }

    $studyId = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // Get previous studies and add the new one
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
        'ethics' => $d['ethics'] ?? ''
    );

    // Save in TXT
    $saved = studyFileSaveAll($studies);

    // Remove DB record if TXT saving fails
    if (!$saved) {

        $deleteStmt = mysqli_prepare($conn, "DELETE FROM studies WHERE id = ?");

        if ($deleteStmt) {
            mysqli_stmt_bind_param($deleteStmt, "i", $studyId);
            mysqli_stmt_execute($deleteStmt);
            mysqli_stmt_close($deleteStmt);
        }
    }

    mysqli_close($conn);

    return $saved;
}


// Get submitted studies
function studyGetSubmitted()
{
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


// Delete study
function studyDelete($id)
{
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

    // Remove deleted study from TXT
    $studies = studyFileGetAll();

    foreach ($studies as $key => $study) {

        if (isset($study['id']) && (int)$study['id'] === (int)$id) {
            unset($studies[$key]);
        }
    }

    return studyFileSaveAll(array_values($studies));
}


// Get researcher information
function researcherGetById($id)
{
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