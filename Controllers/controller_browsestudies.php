<?php
require_once __DIR__ . '/../Models/models_browsestudies.php';

class BrowseStudiesController
{
    public function index(): void
    {
        $studies = BrowseStudy::all();
        require __DIR__ . '/../Views/views_browsestudies.php';
    }
}