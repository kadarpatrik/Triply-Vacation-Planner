<?php
require_once("../db/connection.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['user'])) {
    $errorList = [];

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if(!isset($username)){
        array_push($errorList, "no username");
    }

    if(!isset($email)){
        array_push($errorList, "no email");
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        array_push($errorList, "invalid email");
    }

    if(!isset($password)){
        array_push($errorList, "no password");
    }

    if(strlen($password) < 8){
        array_push($errorList, "password must be at least 8 characters long!");
    }

    if ($errorList) {
        var_dump($errorList);
    } else {
        $emailES = mysqli_real_escape_string($connection, $_POST['email']);
        $usernameES = mysqli_real_escape_string($connection, $_POST['username']);
        $passwordES = mysqli_real_escape_string($connection, $_POST['password']);

        $getEmailQuery = "SELECT * FROM users WHERE email = '{$emailES}';";

        $getEmailResult = mysqli_query($connection, $getEmailQuery);

        if (mysqli_num_rows($getEmailResult) != 0) {
            die("There is already a registered account with this email, please log in!");
        }

        $insertUserQuery = "INSERT INTO users (email, password, username) VALUES (?,?,?);";

        $stmt = mysqli_stmt_init($connection);

        if (mysqli_stmt_prepare($stmt, $insertUserQuery)) {
            $hash = password_hash($passwordES, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sss", $emailES, $hash, $usernameES);
            mysqli_stmt_execute($stmt);
            header("Location:../pages/home_page.php");
        } else {
            die("stmt error");
        }

        $_SESSION['user'] = [
            'username' => $username,
            'email' => $email
        ];
        header('Location: ../pages/profile_page.php');
        exit;
    }

    echo $error;
}