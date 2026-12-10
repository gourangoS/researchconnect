<?php
class Contact
{
    public static function save(array $data): bool
    {
      $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $data['time'] = date('Y-m-d H:i:s');
        return file_put_contents(
            $dir . '/messages.txt',
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) !== false;
    }
}