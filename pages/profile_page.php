<?php
include("page_start.php");
?>

<?php if (!isset($_SESSION['user'])) { ?>
    <!-- ha meg nincs bejelentkezve: -->
    <?php if ($_SESSION['has_account']) { ?>
        <!-- ha van fiokja -->
        <div class="profileContainer">
            <h1>Login</h1>
            <div class="registerCard">
                <form method="post" action="../controllers/login_controller.php">
                    <label>Email:
                        <input type="email" name="email" required>
                    </label>
                    <label>Password:
                        <input type="password" name="password" required>
                    </label>
                    <button type="submit">Log in</button>
                    <a href="../controllers/hasNoAccount_controller.php" class="loginLink">Register</a>
                </form>
            </div>
        </div>
    <?php } else { ?>
        <div class="profileContainer">
            <!-- ha nincs fiokja -->
            <h1>Create an Account</h1>
            <div class="registerCard">
                <form method="post" action="../controllers/register_controller.php">
                    <label>Name:
                        <input type="text" name="username" required>
                    </label>
                    <label>Email:
                        <input type="email" name="email" required>
                    </label>
                    <label>Password:
                        <input type="password" name="password" required>
                    </label>
                    <button type="submit">Sign Up</button>
                    <a href="../controllers/hasAccount_controller.php" class="loginLink">I already have an account!</a>
                </form>
            </div>
        </div>
    <?php } ?>


<?php } else { ?>

    <?php
    require_once("../db/connection.php");

    $email = $_SESSION['user']['email'];

    $query = "SELECT interests FROM users WHERE email = ?";
    $stmt = mysqli_prepare($connection, $query);

    $interests = [];

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $interestsString);

        if (mysqli_stmt_fetch($stmt) && !empty($interestsString)) {
            $interests = array_map('trim', explode(',', $interestsString));
        }

        mysqli_stmt_close($stmt);
    }
    ?>

    <!-- ha mar be van jelentkezve: -->
     <div class="profileContainer">
        <div class="profileCard">

            <img src="../images/stock_pfp.jpg" alt="pfp" title="pfp">

            <h1><?php echo htmlspecialchars($_SESSION['user']['username']); ?></h1>

            <p><?php echo htmlspecialchars($_SESSION['user']['email']); ?></p>

            <br>
            <h3>Interests</h3>
            <hr>

            <ul id="profilePersonalTopics">
                <?php foreach ($interests as $interest) { ?>
                    <li>
                        <button class="interestButton">
                            <?php echo htmlspecialchars($interest); ?>
                        </button>
                    </li>
                <?php } ?>
            </ul>

        </div>
    </div>

<?php } ?>

<?php
include("page_end.php");
?>