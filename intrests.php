<?php
session_start();

$hiba = '';

if (isset($_POST['login_email'])) {
    $email = trim($_POST['login_email']);
    if (isset($_SESSION['user']) && $_SESSION['user']['email'] === $email) {
        $_SESSION['bejelentkezve'] = true;
    } else {
        $hiba = 'No account found with this email. Please register first.';
    }
}

if (isset($_POST['logout'])) {
    $_SESSION['bejelentkezve'] = false;
}

if (isset($_POST['interest']) && !empty($_SESSION['bejelentkezve'])) {
    $valasztott = $_POST['interest'];
    $lista = $_SESSION['user']['interests'];

    if (in_array($valasztott, $lista)) {
        $lista = array_values(array_diff($lista, [$valasztott]));
    } else {
        $lista[] = $valasztott;
    }

    $_SESSION['user']['interests'] = $lista;
}

$erdeklodesek = ['Beach', 'Hiking', 'Museums', 'Food & Drink', 'Nightlife', 'Sports'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Interests</title>
</head>
<body>

<?php if (empty($_SESSION['bejelentkezve'])): ?>

    <h1>Log In</h1>

    <?php if ($hiba): ?>
        <p class="hiba"><?= htmlspecialchars($hiba) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Email:
            <input name="login_email" required>
        </label>
        <button>Log In</button>
    </form>

    <p>Don't have an account yet? <a href="register.php">Register here</a></p>

<?php else: ?>

    <h1>Hi, <?= htmlspecialchars($_SESSION['user']['nev']) ?>!</h1>
    <p>Click on the things you're interested in:</p>

    <form method="post">
        <?php foreach ($erdeklodesek as $e): ?>
            <button name="interest" value="<?= htmlspecialchars($e) ?>"
                    class="<?= in_array($e, $_SESSION['user']['interests']) ? 'kivalasztva' : '' ?>">
                <?= htmlspecialchars($e) ?>
            </button>
        <?php endforeach; ?>
    </form>

    <h3>Your selected interests:</h3>
    <pre><?php print_r($_SESSION['user']['interests']); ?></pre>

    <form method="post">
        <button name="logout">Log Out</button>
    </form>

<?php endif; ?>

</body>
</html>