<?php
require_once __DIR__ . '/config/constants.php';

// Unset only customer session keys so admin sessions in the same browser stay intact
unset($_SESSION['loggedin'], $_SESSION['u_id'], $_SESSION['username']);
session_regenerate_id(true);

header("location: " . SITEURL . "login.php");
exit;
?>
