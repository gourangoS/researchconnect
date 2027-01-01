<?php
require_once __DIR__ . '/researcher_helpers.php';

$active = $active ?? '';
$title = $title ?? 'ResearchConnect';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo h($title); ?> - ResearchConnect</title>
  <link rel="stylesheet" href="../Views/researcher.css">
</head>
<body>
  <div class="container">
    <h1>ResearchConnect</h1>
    <p class="subtitle">Researcher area | PHP MVC with mysqli</p>

    <nav>
      <?php if ($active === 'login') { ?>
        <a href="LoginController.php" class="active">Login</a>
      <?php } else { ?>
        <a href="ResearcherDashboardController.php" class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>">Researcher Dashboard</a>
        <a href="CoResearchersController.php" class="<?php echo $active === 'co-researchers' ? 'active' : ''; ?>">Co-researchers</a>
        <a href="StudyDetailsController.php" class="<?php echo $active === 'study-details' ? 'active' : ''; ?>">Study Details</a>
        <span class="who"><?php echo h($_SESSION['name'] ?? ''); ?> (<?php echo h($_SESSION['role'] ?? ''); ?>)</span>
        <a href="LogoutController.php">Logout</a>
      <?php } ?>
    </nav>
