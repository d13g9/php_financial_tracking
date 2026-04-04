<?php
declare(strict_types=1);

if (!isset($_SESSION['user_id'])) {
    // User is not authenticated
    header('Location: /tracking/login.php');
    exit;
}