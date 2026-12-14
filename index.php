<?php
require __DIR__ . '/includes/auth.php';
redirect(empty($_SESSION['user']) ? 'login.php' : 'pages/dashboard.php');
