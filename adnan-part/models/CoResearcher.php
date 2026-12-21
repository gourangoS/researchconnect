<?php
// Model for the "co_researchers" table: Create, Read, Update, Delete.

class CoResearcher
{
    // READ: all co-researchers, with the email of the user who added them (JOIN)
    public static function all(): array
    {
        $db = Database::connect();
        $sql = 'SELECT c.id, c.name, c.email, c.study, c.access_level, u.email AS added_by
                FROM co_researchers c
                LEFT JOIN users u ON u.id = c.added_by
                ORDER BY c.id DESC';
        return $db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    // READ: co-researchers working on one study
    public static function byStudy(string $study): array
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT name, email, access_level FROM co_researchers WHERE study = ? ORDER BY name');
        $stmt->bind_param('s', $study);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // READ: one co-researcher
    public static function find(int $id): ?array
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT * FROM co_researchers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    // READ: is this email already used?
    public static function emailExists(string $email): bool
    {
        $db = Database::connect();
        $stmt = $db->prepare('SELECT id FROM co_researchers WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $found = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $found;
    }

    // READ: how many co-researchers
    public static function count(): int
    {
        $db = Database::connect();
        $result = $db->query('SELECT COUNT(*) AS total FROM co_researchers');
        return (int) $result->fetch_assoc()['total'];
    }

    // CREATE: add a new co-researcher
    public static function create(string $name, string $email, string $study, string $note, int $addedBy): void
    {
        $db = Database::connect();
        $stmt = $db->prepare(
            'INSERT INTO co_researchers (name, email, study, note, added_by) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssi', $name, $email, $study, $note, $addedBy);
        $stmt->execute();
        $stmt->close();
    }

    // UPDATE: change study and access level
    public static function updateAccess(int $id, string $study, string $accessLevel): void
    {
        $db = Database::connect();
        $stmt = $db->prepare('UPDATE co_researchers SET study = ?, access_level = ? WHERE id = ?');
        $stmt->bind_param('ssi', $study, $accessLevel, $id);
        $stmt->execute();
        $stmt->close();
    }

    // DELETE: remove a co-researcher
    public static function delete(int $id): void
    {
        $db = Database::connect();
        $stmt = $db->prepare('DELETE FROM co_researchers WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
}
