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
    <!-- ha mar be van jelentkezve: -->
    <div class="profileContainer">
        <div class="profileCard">
            <img src="../images/stock_pfp.jpg" alt="pfp" title="pfp">
            <h1>Cat Joe</h1>
            <br>
            <h3>Interests</h3>
            <hr>
            <ul id="profilePersonalTopics">
                <li><button class="interestButton">Museum & Art</button></li>
                <li><button class="interestButton">Fitness & Gym</button></li>
                <li><button class="interestButton">Photography</button></li>
                <li><button class="interestButton">Escape Rooms</button></li>
                <li><button class="interestButton">Historical Sites</button></li>
            </ul>
        </div>
    </div>
<?php }

?>

<?php
include("page_end.php")
    ?>