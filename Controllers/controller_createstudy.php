<?php
require_once __DIR__ . '/../Models/models_createstudy.php';
require_once __DIR__ . '/../Models/LoginModel.php';

class CreateStudyController
{
    const CATEGORIES = ['Social Sciences', 'Psychology', 'Education', 'Neuroscience', 'Health', 'Technology'];

    public function index(): void
    {
       

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Delete
            if (isset($_POST['deleteId'])) {
                $ok = studyDelete((int)$_POST['deleteId']);
                header('Location: index.php?page=create-study' . ($ok ? '&deleted=1' : '') . '#submittedSection');
                exit;
            }

            // Create
            $data = [
                'title'        => trim($_POST['title'] ?? ''),
                'category'     => trim($_POST['category'] ?? ''),
                'summary'      => trim($_POST['summary'] ?? ''),
                'eligibility'  => trim($_POST['eligibility'] ?? ''),
                'time'         => trim($_POST['time'] ?? ''),
                'participants' => trim($_POST['participants'] ?? ''),
                'compensation' => trim($_POST['compensation'] ?? ''),
                'location'     => trim($_POST['location'] ?? ''),
                'start'        => trim($_POST['start'] ?? ''),
                'end'          => trim($_POST['end'] ?? ''),
                'lead'         => trim($_POST['lead'] ?? ''),
                'contact'      => trim($_POST['contact'] ?? ''),
                'ethics'       => isset($_POST['ethics']),
                'researcher_id' => currentResearcherId(),
            ];

            $errors = $this->validate($data);

            if (!empty($errors)) {
                $_SESSION['studyErrors'] = $errors;
                $_SESSION['studyOld']    = $data;
                header('Location: index.php?page=create-study');
                exit;
            }

            if (!studySave($data)) {
                $_SESSION['studyErrors'] = ['form' => 'Could not submit your study. Please try again.'];
                $_SESSION['studyOld']    = $data;
                header('Location: index.php?page=create-study');
                exit;
            }

            header('Location: index.php?page=create-study&created=1');
            exit;
        }

        $errors = $_SESSION['studyErrors'] ?? [];
        $old    = $_SESSION['studyOld'] ?? [];
        unset($_SESSION['studyErrors'], $_SESSION['studyOld']);

          $categories = self::CATEGORIES;
        $studies    = studyGetSubmitted();

        // Login kora researcher er id (login na thakle 1)
        $researcher = researcherGetById((int)currentResearcherId()) ?: [
            'name' => '', 'email' => '', 'university' => '', 'department' => ''
        ];

        $nameParts = preg_split('/\s+/', trim(preg_replace('/^Dr\.?\s+/i', '', $researcher['name'])));
        $initials  = mb_strtoupper(mb_substr($nameParts[0], 0, 1));
        if (count($nameParts) > 1) {
            $initials .= mb_strtoupper(mb_substr(end($nameParts), 0, 1));
        }

        require __DIR__ . '/../Views/views_createstudy.php';
    }

    private function validate(array $d): array
    {
        $errors = [];

        // Title
        if (mb_strlen($d['title']) < 5) {
            $errors['title'] = 'Title must be at least 5 characters.';
        } elseif (mb_strlen($d['title']) > 150) {
            $errors['title'] = 'Title must be 150 characters or less.';
        }

        // Category
        if ($d['category'] === '') {
            $errors['category'] = 'Please select a category.';
        } elseif (!in_array($d['category'], self::CATEGORIES, true)) {
            $errors['category'] = 'Invalid category selected.';
        }

        // Summary
        if (mb_strlen($d['summary']) < 20) {
            $errors['summary'] = 'Summary must be at least 20 characters.';
        } elseif (mb_strlen($d['summary']) > 1000) {
            $errors['summary'] = 'Summary must be 1000 characters or less.';
        }

        // Eligibility
        if (mb_strlen($d['eligibility']) < 10) {
            $errors['eligibility'] = 'Eligibility must be at least 10 characters.';
        } elseif (mb_strlen($d['eligibility']) > 1000) {
            $errors['eligibility'] = 'Eligibility must be 1000 characters or less.';
        }

        // Time commitment
        if ($d['time'] === '') {
            $errors['time'] = 'Time commitment is required.';
        } elseif (mb_strlen($d['time']) > 30) {
            $errors['time'] = 'Time commitment must be 30 characters or less.';
        }

        // Participants
        $count = filter_var($d['participants'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10000]]);
        if ($count === false) {
            $errors['participants'] = 'Enter a number of 1 or more.';
        }

        // Compensation (optional)
        if (mb_strlen($d['compensation']) > 50) {
            $errors['compensation'] = 'Compensation must be 50 characters or less.';
        }

        // Location
        if ($d['location'] === '') {
            $errors['location'] = 'Location is required.';
        } elseif (mb_strlen($d['location']) > 100) {
            $errors['location'] = 'Location must be 100 characters or less.';
        }

        // Start date
        if ($d['start'] === '') {
            $errors['startDate'] = 'Start date is required.';
        } elseif (!$this->validDate($d['start'])) {
            $errors['startDate'] = 'Please enter a valid start date.';
        }

        // End date
        if ($d['end'] === '') {
            $errors['endDate'] = 'End date is required.';
        } elseif (!$this->validDate($d['end'])) {
            $errors['endDate'] = 'Please enter a valid end date.';
        } elseif (!isset($errors['startDate']) && $d['end'] < $d['start']) {
            $errors['endDate'] = 'End date must be after start date.';
        }

        // Lead researcher (optional)
        if (mb_strlen($d['lead']) > 100) {
            $errors['lead'] = 'Lead researcher must be 100 characters or less.';
        }

        // Contact email
        if ($d['contact'] === '') {
            $errors['contactEmail'] = 'Contact email is required.';
        } elseif (!filter_var($d['contact'], FILTER_VALIDATE_EMAIL)) {
            $errors['contactEmail'] = 'Please enter a valid email.';
        } elseif (mb_strlen($d['contact']) > 150) {
            $errors['contactEmail'] = 'Email must be 150 characters or less.';
        }

        // Ethics
        if (!$d['ethics']) {
            $errors['ethics'] = 'Please confirm before submitting.';
        }

        return $errors;
    }

    private function validDate(string $value): bool
    {
        $dt = DateTime::createFromFormat('Y-m-d', $value);
        return $dt && $dt->format('Y-m-d') === $value;
    }
}