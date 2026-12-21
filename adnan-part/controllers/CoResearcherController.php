<?php
// Co-researchers page: Form 3 (add), Form 4 (change access) and delete.

class CoResearcherController extends Controller
{
    // Show the page (GET)
    public function index(array $errors = [], array $old = [], string $failedForm = ''): void
    {
        $this->requireLogin();

        $this->render('coresearchers/index', [
            'title'      => 'Co-researchers',
            'active'     => 'co-researchers',
            'people'     => CoResearcher::all(),
            'errors'     => $errors,
            'old'        => $old,
            'failedForm' => $failedForm,
        ]);
    }

    // Decide which form was sent (POST)
    public function handlePost(): void
    {
        $this->requireLogin();

        $action = $this->post('action');
        if ($action === 'add') {
            $this->add();
        } elseif ($action === 'update') {
            $this->updateAccess();
        } elseif ($action === 'delete') {
            $this->delete();
        } else {
            $this->redirect('co-researchers');
        }
    }

    // CREATE (Form 3)
    private function add(): void
    {
        $old = [
            'name'  => $this->post('name'),
            'email' => $this->post('email'),
            'study' => $this->post('study'),
            'note'  => $this->post('note'),
        ];
        $errors = [];

        if ($old['name'] === '') {
            $errors['name'] = 'Name is required.';
        }
        if ($old['email'] === '') {
            $errors['email'] = 'Email is required.';
        } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (CoResearcher::emailExists($old['email'])) {
            $errors['email'] = 'This email is already added.';
        }
        if (!in_array($old['study'], STUDIES, true)) {
            $errors['study'] = 'Please choose an option for Study.';
        }
        if ($old['note'] === '') {
            $errors['note'] = 'Access note is required.';
        }

        if ($errors) {
            $this->index($errors, $old, 'add');
            return;
        }

        CoResearcher::create($old['name'], $old['email'], $old['study'], $old['note'], $_SESSION['user']['id']);
        flash('Co-researcher added!');
        $this->redirect('co-researchers');
    }

    // UPDATE (Form 4)
    private function updateAccess(): void
    {
        $old = [
            'person' => $this->post('person'),
            'study'  => $this->post('study'),
            'access' => $this->post('access'),
            'reason' => $this->post('reason'),
        ];
        $errors = [];

        $person = ctype_digit($old['person']) ? CoResearcher::find((int) $old['person']) : null;
        if (!$person) {
            $errors['person'] = 'Please choose an option for Co-researcher.';
        }
        if (!in_array($old['study'], STUDIES, true)) {
            $errors['study2'] = 'Please choose an option for Study.';
        }
        if (!in_array($old['access'], ACCESS_LEVELS, true)) {
            $errors['access'] = 'Please choose an option for Access level.';
        }
        if ($old['reason'] === '') {
            $errors['reason'] = 'Reason is required.';
        }

        if ($errors) {
            $this->index($errors, $old, 'update');
            return;
        }

        CoResearcher::updateAccess((int) $old['person'], $old['study'], $old['access']);
        flash('Access updated for ' . $person['name'] . '!');
        $this->redirect('co-researchers');
    }

    // DELETE (button on each table row)
    private function delete(): void
    {
        $id = $this->post('id');
        $person = ctype_digit($id) ? CoResearcher::find((int) $id) : null;

        if ($person) {
            CoResearcher::delete((int) $id);
            flash($person['name'] . ' was removed.');
        }
        $this->redirect('co-researchers');
    }
}
