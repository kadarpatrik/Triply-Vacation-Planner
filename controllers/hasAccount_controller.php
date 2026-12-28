<?php session_start();
$_SESSION['has_account'] = true;
header("Location: ../pages/profile_page.php");