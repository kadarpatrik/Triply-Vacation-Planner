<?php
session_start();
$_SESSION['has_account'] = false;
header("Location:pages/home_page.php");