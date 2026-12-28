<?php session_start() ?>
<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="../interests.js" defer></script>
    <title>Triply</title>
</head>

<body>
    <nav>
        <ul>
            <li><a href="home_page.php">Home</a></li>
            <li><a href="interests_page.php">Interests</a></li>
            <li><a href="planner_page.php">Planner</a></li>
            <li><a href="profile_page.php">Profile</a></li>
        </ul>
        <?php
        if (isset($_SESSION['user'])) {
            ?>
            <a href="../controllers/logout_controller.php"><button class="logoutButton">Log out</button></a>
            <?php
        }
        ?>
    </nav>