<?php
session_start();
require_once("../db/connection.php");

var_dump($_POST['interestsList']);


//lecsekkolni, hogy van e ilyen bejelentkezett felhasznalo
$getEmailQuery = "SELECT * FROM users WHERE email = '{$_SESSION['user']['email']}';";

$getEmailResult = mysqli_query($connection, $getEmailQuery);

if(mysqli_num_rows($getEmailResult)){
    $safeInterests = mysqli_real_escape_string($connection, $_POST['interestsList']);
    $updateInterestsQuery = "UPDATE users SET interests = '{$safeInterests}' WHERE email = '{$_SESSION['user']['email']}';";
    mysqli_query($connection, $updateInterestsQuery);
    header("Location:../pages/profile_page.php");
}else{
    die("nincs ilyen felhasznalo");
}
    