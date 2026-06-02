<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workplace Setting</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../../include_css/footer.css">
    <link rel="stylesheet" href="../css/setting.css">
    
</head>
<body>
    <?php
    if(isset($_SESSION['workplace'])){
        include "../../Include files/Workplace_database.php";
    }elseif(isset($_SESSION['worker'])){
        header("location:../worker/");
    }else{
        header("location:../../registration/workplace/login.php");  
    }
    ?>
    <header><img src="../../img/logo.PNG"></header>
    <div class="setting">
        <ul>
            <li onclick="document.getElementById('edit').click()"><a href="edit.php" id="edit"><i class="far fa-edit"></i> <span>Edit</span></a></li>
            <li onclick="document.getElementById('FAQ').click()"><a href="FAQ.php" id="FAQ"><i class="fas fa-question-circle"></i><span>FAQ</span></a></li>
            <li onclick="document.getElementById('about').click()"><a href="about.php" id="about"><i class="fas fa-info-circle"></i><span>About</span></a></li>
            <li onclick="document.getElementById('delete').click()"><button type="button" id="delete" onclick="appear()"><i class="fas fa-trash-alt"></i><span>Delete account</span></button></li>
            <li onclick="logOut()"><button type="button"><i class="fas fa-sign-out-alt"></i><span>Log out</span></button></li>
        </ul>
    </div>
    <div class="del_window" id="window">
        <h3>Are you sure?</h3>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <button type="button" id="no" onclick="disappear()">No</button>
        <button type="button" onclick="delete_workplace()">Yes</button>
        </form>
    </div>
    <br>
    <br>
    <br>
    <br>
    <footer>
        <div class="container">
            <a href="../../Accounts/workplace">
            <span><i class="fas fa-user-circle"></i></span>
            <h4>Workplace account</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../workplaceUsers/workplaces">
            <span><i class="fas fa-briefcase"></i></span>
            <h4>Workplaces</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../home/workplace?description=worker">
            <span><i class="fas fa-home-lg-alt"></i></span>
            <h4>Home</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../workplaceUsers/workers">
            <span><i class="fas fa-users"></i></span>
            <h4>Workers</h4>
            </a>
        </div>
        <div class="container active">
            <a href="">
            <span><i class="fas fa-cog"></i></span>
            <h4>Setting</h4>
            </a>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../include_JS/normalHeader.js"></script>
    <script src="../js/setting.js"></script>
</body>
</html>