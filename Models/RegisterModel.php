<?php

require_once __DIR__ . "/DB_connection.php";

function emailExists($email) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }


    $sql = "SELECT email FROM registerdinfo WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    $found = $result && mysqli_num_rows($result) > 0;

    mysqli_close($conn);
    return $found;
}

function registerUser($fname, $lname, $email, $role, $organization, $password) {
    $conn = getConnection();
    if (!$conn) {
        return false;
    }

    // password hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO registerdinfo (email, firstName, lastName, role, organization, password)
    VALUES ('$email', '$fname', '$lname', '$role', '$organization', '$hashedPassword')";
    $isSaved = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $isSaved;
}
?>