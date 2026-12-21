<?php
// Model for the "users" table. Only talks to the database.

class User
{
    // Find one user by email (used for login)
    public static function findByEmail(string $email): ?array
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT id, role, email, password FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    // Count all users
    public static function count(): int
    {
        $db = Database::connect();
        $result = $db->query('SELECT COUNT(*) AS total FROM users');
        return (int) $result->fetch_assoc()['total'];
    }

    // Show the seeded demo accounts on the login page
    public static function demoAccounts(): array
    {
        $db = Database::connect();
        $result = $db->query('SELECT role, email FROM users ORDER BY id');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
