<?php
// Researcher Dashboard: number cards from the database + Form 5 (message participants).

class DashboardController extends Controller
{
    public function index(array $errors = [], array $old = []): void
    {
        $this->requireLogin();

        $this->render('dashboard/index', [
            'title'    => 'Researcher Dashboard',
            'active'   => 'dashboard',
            'stats'    => [
                'Co-researchers'  => CoResearcher::count(),   // from table 2
                'Registered users' => User::count(),           // from table 1
                'Active studies'  => count(STUDIES),
            ],
            'latest'   => array_slice(CoResearcher::all(), 0, 3),
            'messages' => $_SESSION['messages'] ?? [],
            'errors'   => $errors,
            'old'      => $old,
        ]);
    }

    // Form 5: validate and keep the message for this session
    public function sendMessage(): void
    {
        $this->requireLogin();

        $old = [
            'study'    => $this->post('study'),
            'subject'  => $this->post('subject'),
            'message'  => $this->post('message'),
            'sendDate' => $this->post('sendDate'),
        ];
        $errors = [];

        if (!in_array($old['study'], STUDIES, true)) {
            $errors['study'] = 'Please choose an option for Study.';
        }
        if ($old['subject'] === '') {
            $errors['subject'] = 'Subject is required.';
        }
        if ($old['message'] === '') {
            $errors['message'] = 'Message is required.';
        } elseif (strlen($old['message']) < 10) {
            $errors['message'] = 'Message must be at least 10 characters.';
        }
        if ($old['sendDate'] === '') {
            $errors['sendDate'] = 'Send date is required.';
        } elseif (!isFutureDate($old['sendDate'])) {
            $errors['sendDate'] = 'Please choose today or a future date.';
        }

        if ($errors) {
            $this->index($errors, $old);
            return;
        }

        $_SESSION['messages'][] = [
            'subject' => $old['subject'],
            'study'   => $old['study'],
            'date'    => $old['sendDate'],
        ];
        flash('Message scheduled!');
        $this->redirect('dashboard');
    }
}
