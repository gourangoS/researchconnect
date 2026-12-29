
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

    public static function getByName(string $name): ?array
    {
        $conn = getConnection();

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id, name, role, email, password_hash
             FROM participants
             WHERE name = ?
             LIMIT 1"
        );

        if (!$stmt) {
            mysqli_close($conn);
            return null;
        }

        mysqli_stmt_bind_param($stmt, "s", $name);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $account = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $account ?: null;
    }

    public static function update(int $id, array $data): array
    {
        $errors = [];

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');

        $currentPassword = $data['currentPassword'] ?? '';
        $newPassword = $data['newPassword'] ?? '';
        $confirmPassword = $data['confirmPassword'] ?? '';

        $account = self::getById($id);

        if (!$account) {
            return [
                'success' => false,
                'errors' => ['form' => 'Participant account not found.']
            ];
        }

        $newName = $name !== '' ? $name : $account['name'];
        $newEmail = $email !== '' ? $email : ($account['email'] ?? '');
        $newPasswordHash = $account['password_hash'] ?? '';

        if ($name !== '') {
            if (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
                $errors['name'] = 'Name must be between 3 and 100 characters.';
            } elseif (!preg_match("/^[\p{L} .'-]+$/u", $name)) {
                $errors['name'] = 'Please enter a valid name.';
            }
        }

        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Please enter a valid email address.';
            } elseif (strlen($email) > 255) {
                $errors['email'] = 'Email must be 255 characters or less.';
            }
        }

        $passwordRequested =
            $currentPassword !== '' ||
            $newPassword !== '' ||
            $confirmPassword !== '';

        if ($passwordRequested) {

            if ($newPassword === '') {
                $errors['newPassword'] = 'Enter your new password.';
            } elseif (strlen($newPassword) < 8) {
                $errors['newPassword'] = 'Password must be at least 8 characters.';
            }

            if ($confirmPassword === '') {
                $errors['confirmPassword'] = 'Confirm your new password.';
            } elseif ($newPassword !== $confirmPassword) {
                $errors['confirmPassword'] = 'Passwords do not match.';
            }

            if (!empty($account['password_hash'])) {
                if ($currentPassword === '') {
                    $errors['currentPassword'] = 'Enter your current password.';
                } elseif (!password_verify(
                    $currentPassword,
                    $account['password_hash']
                )) {
                    $errors['currentPassword'] = 'Current password is incorrect.';
                }
            }

            if (
                !isset($errors['currentPassword']) &&
                !isset($errors['newPassword']) &&
                !isset($errors['confirmPassword'])
            ) {
                $newPasswordHash = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );
            }
        }

        if ($name === '' && $email === '' && !$passwordRequested) {
            $errors['form'] = 'Please enter something to update.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        $conn = getConnection();

        if ($newEmail !== '') {
            $stmt = mysqli_prepare(
                $conn,
                "SELECT id FROM participants
                 WHERE email = ? AND id != ?
                 LIMIT 1"
            );

            if (!$stmt) {
                mysqli_close($conn);

                return [
                    'success' => false,
                    'errors' => ['form' => 'Database query failed.']
                ];
            }

            mysqli_stmt_bind_param($stmt, "si", $newEmail, $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $emailExists = mysqli_num_rows($result) > 0;

            mysqli_stmt_close($stmt);

            if ($emailExists) {
                mysqli_close($conn);

                return [
                    'success' => false,
                    'errors' => [
                        'email' => 'This email is already used by another account.'
                    ]
                ];
            }
        }

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE participants
             SET name = ?, email = ?, password_hash = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            mysqli_close($conn);

            return [
                'success' => false,
                'errors' => ['form' => 'Database update could not be prepared.']
            ];
        }

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $newName,
            $newEmail,
            $newPasswordHash,
            $id
        );

        $updated = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        if (!$updated) {
            return [
                'success' => false,
                'errors' => [
                    'form' => 'Information could not be saved. Please try again.'
                ]
            ];
        }

        return [
            'success' => true,
            'errors' => []
        ];
    }
}
