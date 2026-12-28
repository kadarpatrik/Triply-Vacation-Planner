<?php
include("page_start.php")
?>

<?php if(isset($_SESSION['user'])){ ?>
    <div class="interestContainer">
        <div class=" interestCard">
            <h2>List of Intersts</h2>
            <hr>
            <ul id="topicListUl">
            </ul>
        </div>
            
        <div class="vr"></div>
        
        <div class=" interestCard">
            <h2>List of Your Intersts</h2>
            <hr>
            <ul id="personalTopicsUl">
            </ul>
        </div>
    </div>
<?php }else{header("Location: profile_page.php");} ?>
<?php    
include("page_end.php")
?>