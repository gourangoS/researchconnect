
<?php

require_once __DIR__ . '/db.php';

function getApprovedStudies()
{
    $conn = getConnection();

    $sql = "SELECT * FROM approvedStudies ORDER BY id DESC LIMIT 3";
    $result = mysqli_query($conn, $sql);

    $studies = array();

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $studies[] = $row;
        }
    }

    mysqli_close($conn);

    return $studies;
}

function saveContact($data)
{
    $conn = getConnection();

    $sql = "INSERT INTO contact_messages
            (name, email, department, subject, message)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        mysqli_close($conn);
        return false;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $data['name'],
        $data['email'],
        $data['department'],
        $data['subject'],
        $data['message']
    );

    $dbResult = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if (!$dbResult) {
        return false;
    }

    $folder = __DIR__ . '/../data';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $text = "Name: " . $data['name'] . PHP_EOL;
    $text .= "Email: " . $data['email'] . PHP_EOL;
    $text .= "Department: " . $data['department'] . PHP_EOL;
    $text .= "Subject: " . $data['subject'] . PHP_EOL;
    $text .= "Message: " . $data['message'] . PHP_EOL;
    $text .= "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
    $text .= "----------------------------------------" . PHP_EOL;

    $fileResult = file_put_contents(
        $folder . '/contact.txt',
        $text,
        FILE_APPEND | LOCK_EX
    );

    return $fileResult !== false;
}

?>
