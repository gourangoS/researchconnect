
<?php

require_once __DIR__ . '/db.php';

class ParticipantStudy
{
    public static function all(): array
    {
        $conn = getConnection();

        $sql = "SELECT id, category, mode, title, description, researcher,
                       duration, reward, dates, location, status
                FROM approvedStudies
                ORDER BY id DESC";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            mysqli_close($conn);
            return [];
        }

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

        mysqli_free_result($result);
        mysqli_close($conn);

        return $studies;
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

        mysqli_stmt_bind_param(
            $stmt,
            "sis",
            $study,
            $rating,
            $comment
        );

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
