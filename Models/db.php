<?php
function getConnection() {
    $conn = mysqli_connect('localhost', 'root', '', 'researchconnect');

    if (!$conn) {
        die('Database connection failed');
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
?>