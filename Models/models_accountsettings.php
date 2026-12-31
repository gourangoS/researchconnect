
<?php

require_once __DIR__ . '/db.php';

class AccountSetting
{
    public static function getById(int $id): ?array
    {
        $conn = getConnection();

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, role, email, password_hash
             FROM participants
             WHERE id = ?
             LIMIT 1"
        );

        if (!$stmt) {
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $account = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $account ?: null;
    }


    public static function emailExists(string $email, int $excludeId): bool
    {
        $conn = getConnection();

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id
             FROM participants
             WHERE email = ?
             AND id != ?
             LIMIT 1"
        );

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param($stmt, "si", $email, $excludeId);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($result) > 0;

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $exists;
    }


    public static function update(
        int $id,
        string $name,
        string $email,
        string $passwordHash
    ): bool {

        $conn = getConnection();

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE participants
             SET name = ?,
                 email = ?,
                 password_hash = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $name,
            $email,
            $passwordHash,
            $id
        );

        $updated = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        if (!$updated) {
            return false;
        }

        $account = self::getById($id);

        if (!$account) {
            return false;
        }

        $folder = __DIR__ . '/../data';

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $text = "Participant ID: " . $account['id'] . PHP_EOL;
        $text .= "Name: " . $account['name'] . PHP_EOL;
        $text .= "Email: " . $account['email'] . PHP_EOL;
        $text .= "Role: " . $account['role'] . PHP_EOL;
        $text .= "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
        $text .= "----------------------------------------" . PHP_EOL;

        $fileResult = file_put_contents(
            $folder . '/account.txt',
            $text,
            LOCK_EX
        );

        return $fileResult !== false;
    }
}

?>
