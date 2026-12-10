<?php
class Study
{
    private static function file(): string
    {
        return __DIR__ . '/../data/studies.txt';
    }

    public static function save(array $data): bool
    {
        $dir = dirname(self::file());
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $data['time'] = date('Y-m-d H:i:s');
        return file_put_contents(
            self::file(),
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) !== false;
    }

    public static function all(): array
    {
        if (!file_exists(self::file())) {
            return [];
        }
        $studies = [];
        $lines = file(self::file(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $row = json_decode($line, true);
            if ($row) {
                $studies[] = $row;
            }
        }
        return $studies;
    }
}