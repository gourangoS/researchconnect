<?php
// Settings used by the whole project.

date_default_timezone_set('Asia/Dhaka');

// ---------- Database ----------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'researchconnect');

// ---------- Lists used by dropdowns and validation ----------
const ROLES = ['Participant', 'Researcher', 'Co-researcher', 'Admin'];

const ROLE_INFO = [
    'Participant'   => 'Browse studies and apply to join them.',
    'Researcher'    => 'Create studies and message participants.',
    'Co-researcher' => 'Help a researcher run a study.',
    'Admin'         => 'Manage users and approve studies.',
];

const STUDIES = ['Sleep and Memory Study', 'Diet and Mood Study', 'Screen Time Survey'];

const ACCESS_LEVELS = ['View only', 'Edit', 'Full access'];

// Extra details shown on the Study Details page
const STUDY_INFO = [
    'Sleep and Memory Study' => ['Location' => 'Dhaka, Bangladesh', 'Duration' => '4 weeks', 'Compensation' => '1000 BDT', 'Spots left' => '12', 'Status' => 'Open'],
    'Diet and Mood Study'    => ['Location' => 'Chattogram, Bangladesh', 'Duration' => '6 weeks', 'Compensation' => '1500 BDT', 'Spots left' => '8', 'Status' => 'Open'],
    'Screen Time Survey'     => ['Location' => 'Online', 'Duration' => '2 weeks', 'Compensation' => '500 BDT', 'Spots left' => '0', 'Status' => 'Closed'],
];
