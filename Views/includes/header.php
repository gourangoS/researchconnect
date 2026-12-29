<?php
$active = $active ?? '';
$title = $title ?? 'ResearchConnect';
function on($k) { global $active; return $k === $active ? 'on' : ''; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($title); ?> - ResearchConnect</title>
<link rel="stylesheet" href="../Views/coresearcher.css">
</head>
<body>
<aside><h2>ResearchConnect</h2>
<a href="CoresearcherStudiesController.php" class="<?php echo on('studies'); ?>">My studies</a>
<a href="WorkspaceController.php" class="<?php echo on('workspace'); ?>">Workspace</a>
<a href="AdminDashboardController.php" class="<?php echo on('admin'); ?>">Admin dashboard</a>
<a href="ManageUsersController.php" class="<?php echo on('users'); ?>">Manage users</a></aside>
<main>
