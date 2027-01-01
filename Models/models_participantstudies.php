<?php

require_once __DIR__ . '/db.php';

class ParticipantStudy
{
    public static function all(int $participantId): array
    {
        $conn = getConnection();

        $sql = "SELECT s.id, s.category, s.mode, s.title, s.description, s.researcher,
                       s.duration, s.reward, s.dates, s.location, s.status
                FROM approvedStudies s
                WHERE NOT EXISTS (
                    SELECT 1 FROM apply_studies a
                    WHERE a.participant_id = ?
                    AND a.title = s.title
                    AND a.is_withdrawn = 0
                )
                ORDER BY s.id DESC";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return [];
        }

        mysqli_stmt_bind_param($stmt, "i", $participantId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $studies = [];

        while ($row = mysqli_fetch_assoc($result)) {

            $studies[] = [
                'id' => $row['id'],
                'category' => $row['category'] ?? '',
                'mode' => $row['mode'] ?? '',
                'title' => $row['title'] ?? '',
                'description' => $row['description'] ?? '',
                'researcher' => $row['researcher'] ?? '',
                'duration' => $row['duration'] ?? '',
                'reward' => $row['reward'] ?? '',
                'dates' => $row['dates'] ?? '',
                'location' => $row['location'] ?? '',
                'status_class' => 'published',
                'status_label' => $row['status'] ?? 'Recruiting participants',
                'action' => 'Apply'
            ];
        }

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $studies;
    }


    public static function apply(int $studyId, int $participantId): bool
    {
        $conn = getConnection();

        $sql = "INSERT INTO apply_studies
                    (participant_id, title, researcher, location, study_mode,
                     applied_date, study_dates, status, note)
                SELECT ?, s.title, COALESCE(s.researcher, ''), COALESCE(s.location, ''),
                       COALESCE(s.mode, 'In person'), CURDATE(), COALESCE(s.dates, ''),
                       'Pending', 'Awaiting researcher decision'
                FROM approvedStudies s
                WHERE s.id = ?
                AND NOT EXISTS (
                    SELECT 1 FROM apply_studies a
                    WHERE a.participant_id = ?
                    AND a.title = s.title
                    AND a.is_withdrawn = 0
                )";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        mysqli_stmt_bind_param($stmt, "iii", $participantId, $studyId, $participantId);
        mysqli_stmt_execute($stmt);
        $saved = mysqli_stmt_affected_rows($stmt) === 1;

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $saved;
    }


    public static function saveFeedback(array $data): bool
    {
        $conn = getConnection();

        $sql = "INSERT INTO participant_feedback
                (study, rating, comment)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return false;
        }

        $study = $data['study'];
        $rating = (int)$data['rating'];
        $comment = $data['comment'];

        mysqli_stmt_bind_param($stmt, "sis", $study, $rating, $comment);

        $saved = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        if (!$saved) {
            return false;
        }

        $dir = __DIR__ . '/../data';

        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $text = "Study: " . $study . PHP_EOL;
        $text .= "Rating: " . $rating . PHP_EOL;
        $text .= "Comment: " . $comment . PHP_EOL;
        $text .= "Date: " . date('Y-m-d H:i:s') . PHP_EOL;
        $text .= "----------------------------------------" . PHP_EOL;

        $fileResult = file_put_contents(
            $dir . '/feedback.txt',
            $text,
            FILE_APPEND | LOCK_EX
        );

        return $fileResult !== false;
    }
}

?>