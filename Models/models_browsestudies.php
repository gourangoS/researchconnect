
<?php

require_once __DIR__ . '/db.php';

class BrowseStudy
{
    public static function all($search = '', $category = '', $mode = '', $compensation = '', $sort = 'recent'): array
    {
        $conn = getConnection();

        $sql = "SELECT * FROM approvedStudies WHERE 1=1";

        $params = [];
        $types = '';

        if ($search !== '') {
            $sql .= " AND (title LIKE ? OR description LIKE ? OR researcher LIKE ?)";

            $keyword = '%' . $search . '%';

            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;

            $types .= 'sss';
        }

        if ($category !== '') {
            $sql .= " AND category = ?";

            $params[] = $category;
            $types .= 's';
        }

        if ($mode !== '') {
            $sql .= " AND mode = ?";

            $params[] = $mode;
            $types .= 's';
        }

        if ($compensation === 'under500') {
            $sql .= " AND CAST(REPLACE(REPLACE(REPLACE(reward, '৳', ''), ',', ''), ' bKash', '') AS UNSIGNED) < 500";
        } elseif ($compensation === '500to1000') {
            $sql .= " AND CAST(REPLACE(REPLACE(REPLACE(reward, '৳', ''), ',', ''), ' bKash', '') AS UNSIGNED) BETWEEN 500 AND 1000";
        }

        if ($sort === 'title') {
            $sql .= " ORDER BY title ASC";
        } else {
            $sql .= " ORDER BY id DESC";
        }

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            mysqli_close($conn);
            return [];
        }

        if (!empty($params)) {
            $bindParams = [];
            $bindParams[] = $types;

            foreach ($params as $key => $value) {
                $bindParams[] = &$params[$key];
            }

            call_user_func_array('mysqli_stmt_bind_param', array_merge([$stmt], $bindParams));
        }

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $studies = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        return $studies;
    }
}

?>
