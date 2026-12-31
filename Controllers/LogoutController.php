<?php
// Adnan - Logout
session_start();
session_unset();
session_destroy();

header("Location: LoginController.php?msg=logout");
exit();
