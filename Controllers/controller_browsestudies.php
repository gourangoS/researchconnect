
<?php

require_once __DIR__ . '/../Models/models_browsestudies.php';

class BrowseStudiesController
{
    public function index(): void
    {
        $errors = [];

        $search = trim($_GET['q'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $mode = trim($_GET['mode'] ?? '');
        $compensation = trim($_GET['compensation'] ?? '');
        $sort = trim($_GET['sort'] ?? 'recent');

        $allowedCategories = [
            '',
            'All categories',
            'Psychology',
            'Education',
            'Social Sciences',
            'Neuroscience',
            'Health',
            'Technology'
        ];

        $allowedModes = [
            '',
            'In person'
        ];

        $allowedCompensation = [
            '',
            'under500',
            '500to1000'
        ];

        $allowedSort = [
            'recent',
            'title'
        ];

        if (strlen($search) > 100) {
            $errors[] = 'Search cannot exceed 100 characters.';
            $search = '';
        }

        if (!in_array($category, $allowedCategories, true)) {
            $errors[] = 'Invalid category selected.';
            $category = '';
        }

        if (!in_array($mode, $allowedModes, true)) {
            $errors[] = 'Invalid study mode selected.';
            $mode = '';
        }

        if (!in_array($compensation, $allowedCompensation, true)) {
            $errors[] = 'Invalid compensation selected.';
            $compensation = '';
        }

        if (!in_array($sort, $allowedSort, true)) {
            $errors[] = 'Invalid sorting option.';
            $sort = 'recent';
        }

        if ($category === 'All categories') {
            $category = '';
        }

        $studies = BrowseStudy::all(
            $search,
            $category,
            $mode,
            $compensation,
            $sort
        );

        require __DIR__ . '/../Views/views_browsestudies.php';
    }
}

?>
