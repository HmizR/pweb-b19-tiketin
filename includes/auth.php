<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function require_login() {
    if (empty($_SESSION['user'])) redirect('login.php');
}
