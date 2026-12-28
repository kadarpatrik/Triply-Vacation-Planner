<?php session_start();
require_once("../db/connection.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $emailES = mysqli_real_escape_string($connection, $_POST['email']);
    $passwordES = mysqli_real_escape_string($connection, $_POST['password']);
    $errorList = [];

    if (!isset($emailES)) {
        array_push($errorList, 'no email');
    }

    if (!isset($passwordES)) {
        array_push($errorList, 'no password');
    }

    $getEmailQuery = "SELECT * FROM users WHERE email = '{$emailES}';";

    $getEmailResult = mysqli_query($connection, $getEmailQuery);


    if (mysqli_num_rows($getEmailResult) == 0) {
        array_push($errorList, "There isn't any accounts with this email, please register!");
    } else {
        $user = mysqli_fetch_assoc($getEmailResult);

        if (password_verify($passwordES, $user['password'])) {
            $_SESSION['user'] = [
                'username' => $user['username'],
                'email' => $user['email']
            ];

            header("Location: ../pages/home_page.php");
        }else{
            array_push($errorList, "Incorrect password");
        }
    }

    if ($errorList) {
        var_dump($errorList);
    } else {
        echo $_SESSION['user'];
    }
}