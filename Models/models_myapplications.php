<?php
class MyApplication
{
    public static function all(): array
    {
        return [
            [
                'title'      => 'Sleep & Student Wellbeing',
                'researcher' => 'Dr. Farhana Rahman',
                'location'   => 'AIUB Research Lab',
                'applied'    => '16 Oct 2026',
                'dates'      => '2–13 Nov 2026',
                'status'     => 'Pending',
                'note'       => 'Awaiting researcher decision',
            ],
            [
                'title'      => 'Digital Learning Habits',
                'researcher' => 'Dr. Farhana Rahman',
                'location'   => 'AIUB Research Lab',
                'applied'    => '13 Oct 2026',
                'dates'      => '9–20 Nov 2026',
                'status'     => 'Accepted',
                'note'       => 'Accepted 15 Oct 2026',
            ],
            [
                'title'      => 'Urban Spaces & Wellbeing',
                'researcher' => 'Dr. Mahmudul Hasan',
                'location'   => 'AIUB Research Lab',
                'applied'    => '12 Oct 2026',
                'dates'      => '4–18 Nov 2026',
                'status'     => 'Rejected',
                'note'       => 'Not selected · 14 Oct 2026',
            ],
        ];
    }

    public static function saveWithdrawal(array $data): bool
    {
        $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $data['time'] = date('Y-m-d H:i:s');
        return file_put_contents(
            $dir . '/withdrawals.txt',
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) !== false;
    }
}