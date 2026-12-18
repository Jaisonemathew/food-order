<?php 
require_once __DIR__ . '/../config/constants.php';

// Unset only admin session keys so customer sessions in the same browser stay intact
unset($_SESSION['user'], $_SESSION['login']);
session_regenerate_id(true);

header('location:' . SITEURL . 'admin/login.php');
exit;
?>
