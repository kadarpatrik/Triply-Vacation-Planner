<?php
include("page_start.php")
    ?>

<?php if (isset($_SESSION['user'])) { ?>
    <div class="interestContainer">
        <div class=" interestCard">
            <h2>List of Intersts</h2>
            <hr>
            <ul id="topicListUl">
            </ul>
        </div>

        <div class="vr"></div>

        <div class="interestCard">
            <h2>List of Your Intersts</h2>
            <hr>
            <form action="../controllers/interests_controller.php" method="post">
                <input type="hidden" name="interestsList" id="hiddenInput">
                <ul id="personalTopicsUl">
                </ul>
                <div id="interestSubmitButton" style="display: none;">
                    <hr>
                    <button name="submit" type="submit" id="iSubmitButton">Upload Interests</button>
                </div>
            </form>
        </div>
    </div>
<?php } else {
    header("Location: profile_page.php");
} ?>
<?php
include("page_end.php")
    ?>