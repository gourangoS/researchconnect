<?php
// Study Details page: study info, team from the database, Form 2 (apply to study).

class StudyController extends Controller
{
    public function index(array $errors = [], array $old = []): void
    {
        $this->requireLogin();

        // Which study is selected? (default = the first one)
        $study = $_GET['study'] ?? STUDIES[0];
        if (!in_array($study, STUDIES, true)) {
            $study = STUDIES[0];
        }

        $this->render('study/details', [
            'title'        => 'Study Details',
            'active'       => 'study-details',
            'study'        => $study,
            'info'         => STUDY_INFO[$study],
            'team'         => CoResearcher::byStudy($study),   // from table 2
            'applications' => $_SESSION['applications'] ?? [],
            'errors'       => $errors,
            'old'          => $old,
        ]);
    }

    // Form 2: validate and keep the application for this session
    public function apply(): void
    {
        $this->requireLogin();

        $old = [
            'fullName'      => $this->post('fullName'),
            'phone'         => $this->post('phone'),
            'availableDate' => $this->post('availableDate'),
            'why'           => $this->post('why'),
            'consent'       => $this->post('consent'),
        ];
        $errors = [];

        if ($old['fullName'] === '') {
            $errors['fullName'] = 'Full name is required.';
        }
        if ($old['phone'] === '') {
            $errors['phone'] = 'Phone is required.';
        } elseif (!preg_match('/^[0-9+\-\s]{7,15}$/', $old['phone'])) {
            $errors['phone'] = 'Please enter a valid phone number.';
        }
        if ($old['availableDate'] === '') {
            $errors['availableDate'] = 'Available date is required.';
        } elseif (!isFutureDate($old['availableDate'])) {
            $errors['availableDate'] = 'Please choose today or a future date.';
        }
        if ($old['why'] === '') {
            $errors['why'] = 'Why do you want to join? is required.';
        } elseif (strlen($old['why']) < 10) {
            $errors['why'] = 'Why do you want to join? must be at least 10 characters.';
        }
        if ($old['consent'] === '') {
            $errors['consent'] = 'Please tick this box to continue.';
        }

        if ($errors) {
            $this->index($errors, $old);
            return;
        }

        $_SESSION['applications'][] = [
            'name' => $old['fullName'],
            'date' => $old['availableDate'],
        ];
        flash('Your application has been sent!');
        $this->redirect('study-details', ['study' => $_GET['study'] ?? STUDIES[0]]);
    }
}
