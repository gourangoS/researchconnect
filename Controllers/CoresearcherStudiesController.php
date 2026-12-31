<?php
session_start();
require_once __DIR__ . '/../Models/StudyModel.php';

$q = trim($_GET['q'] ?? '');
$st = $_GET['st'] ?? '';
$studies = searchStudies($q, $st);

$title = 'My studies'; $active = 'studies';
include __DIR__ . '/../Views/coresearcher_studies.php';
