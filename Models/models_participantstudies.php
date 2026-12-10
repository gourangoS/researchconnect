<?php
class ParticipantStudy
{
    public static function all(): array
    {
        return [
            [
                'category'     => 'Psychology',
                'mode'         => 'In person',
                'title'        => 'Sleep & Student Wellbeing',
                'description'  => 'Help us understand how sleep habits shape wellbeing and daily life for university students.',
                'researcher'   => 'Dr. Farhana Rahman',
                'duration'     => '30 minutes',
                'reward'       => '৳500 bKash',
                'dates'        => '2–13 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'pending',
                'status_label' => 'Pending',
                'action'       => 'View study',
            ],
            [
                'category'     => 'Education',
                'mode'         => 'In person',
                'title'        => 'Digital Learning Habits',
                'description'  => 'Share how you use digital tools to study, stay focused and learn something new.',
                'researcher'   => 'Dr. Farhana Rahman',
                'duration'     => '45 minutes',
                'reward'       => '৳700 bKash',
                'dates'        => '9–20 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'accepted',
                'status_label' => 'Accepted',
                'action'       => 'View study',
            ],
            [
                'category'     => 'Social Sciences',
                'mode'         => 'In person',
                'title'        => 'Urban Spaces & Wellbeing',
                'description'  => 'Explore the connection between everyday city spaces and your sense of wellbeing.',
                'researcher'   => 'Dr. Mahmudul Hasan',
                'duration'     => '60 minutes',
                'reward'       => '৳1,000 bKash',
                'dates'        => '4–18 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'rejected',
                'status_label' => 'Rejected',
                'action'       => 'View study',
            ],
            [
                'category'     => 'Neuroscience',
                'mode'         => 'In person',
                'title'        => 'Memory & Attention',
                'description'  => 'Take part in simple computer-based tasks exploring memory and focused attention.',
                'researcher'   => 'Dr. Farhana Rahman',
                'duration'     => '60 minutes',
                'reward'       => '৳1,000 bKash',
                'dates'        => '16–27 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'published',
                'status_label' => 'Recruiting participants',
                'action'       => 'Apply',
            ],
            [
                'category'     => 'Health',
                'mode'         => 'In person',
                'title'        => 'Everyday Nutrition Choices',
                'description'  => 'Tell us about the factors that influence your everyday food and nutrition choices.',
                'researcher'   => 'Dr. Samira Akter',
                'duration'     => '20 minutes',
                'reward'       => '৳300 bKash',
                'dates'        => '2–16 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'published',
                'status_label' => 'Recruiting participants',
                'action'       => 'Apply',
            ],
            [
                'category'     => 'Technology',
                'mode'         => 'In person',
                'title'        => 'Trust in AI Assistants',
                'description'  => 'Help researchers learn how people evaluate and use AI-powered assistants.',
                'researcher'   => 'Dr. Arif Hossain',
                'duration'     => '40 minutes',
                'reward'       => '৳700 bKash',
                'dates'        => '6–20 Nov 2026',
                'location'     => 'AIUB Research Lab',
                'status_class' => 'published',
                'status_label' => 'Recruiting participants',
                'action'       => 'Apply',
            ],
        ];
    }

    public static function saveFeedback(array $data): bool
    {
        $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $data['time'] = date('Y-m-d H:i:s');
        return file_put_contents(
            $dir . '/feedback.txt',
            json_encode($data, JSON_UNESCAPED_UNICODE) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) !== false;
    }
}