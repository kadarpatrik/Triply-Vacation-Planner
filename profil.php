<?php
session_start();

$hiba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nev = trim($_POST['nev'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nev === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hiba = 'Please enter a name and a valid email address.';
    } else {
        $_SESSION['user'] = [
            'nev'       => $nev,
            'email'     => $email,
            'interests' => []
        ];
        header('Location: interests.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
</head>
<body>
    <h1>Create an Account</h1>

    <?php if ($hiba): ?>
        <p class="hiba"><?= htmlspecialchars($hiba) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Name:
            <input type="text" name="nev" required>
        </label>

        <label>Email:
            <input type="email" name="email" required>
        </label>

        <button type="submit">Create Account</button>
    </form>
</body>
</html>