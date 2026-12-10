<?php
class AccountSetting
{
    private static function file(): string
    {
        return __DIR__ . '/../data/account.txt';
    }

    public static function get(): array
    {
        $default = [
            'name'  => 'Sabbir Hossain',
            'email' => 'sabbirhossain@gmail.com',
        ];

        if (!file_exists(self::file())) {
            return $default;
        }

        $saved = json_decode(file_get_contents(self::file()), true);
        return is_array($saved) ? array_merge($default, $saved) : $default;
    }

    // Khali field thakle purono value thakbe
    public static function update(array $data): bool
    {
        $account = self::get();

        if ($data['name'] !== '') {
            $account['name'] = $data['name'];
        }
        if ($data['email'] !== '') {
            $account['email'] = $data['email'];
        }
        if ($data['newPassword'] !== '') {
            $account['password'] = password_hash($data['newPassword'], PASSWORD_DEFAULT);
        }

        $dir = dirname(self::file());
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        return file_put_contents(
            self::file(),
            json_encode($account, JSON_UNESCAPED_UNICODE),
            LOCK_EX
        ) !== false;
    }
}