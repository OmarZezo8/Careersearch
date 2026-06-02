<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login your workplace account and search for workers.">
    <title>Login WorkPlace account</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../css/Create_Login.css">
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['workplace'])){
        header("location:../../Accounts/workplace/");
    }elseif(isset($_SESSION['worker'])){
        header("location:../../Accounts/worker/");
    }
    $workplace_email=$workplace_password=$incorrect="";
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $workplace_email=$_POST['Workplace_email'];
        $workplace_password=$_POST["Workplace_password"];
        $sql=$conn->prepare("SELECT * FROM workplaces where workplace_password='$workplace_password' and workplace_email='$workplace_email'");
        $sql->execute();
        $rownom=$sql->rowcount();
        if($rownom>0){
            $_SESSION['workplaceEmail']=$workplace_email;
            $_SESSION['workplacePassword']=$workplace_password;
            $_SESSION["workplace"]="workplace";
            header("location:../../Accounts/workplace/");
        }else{
            $incorrect="Incorrect Email or password";
        }
    }
    ?>
    <header><img src="../../img/logo.PNG"></header>
    <section class="login_page">
        <h1>Login WorkPlace account</h1>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post" >
        <div class="area login_inp">
            <input type="text" name="Workplace_email" placeholder="Workplace E-mail"  value="<?php echo $workplace_email?>">
        </div>
        <div class="area login_inp">
            <input type="password" name="Workplace_password" id="pass" placeholder="Workplace password" autocomplete="off">
            <span class="eye" onclick="show()"><i class="fas fa-eye eye"></i></span>
            <span class="eye-slash" onclick="show()"><i class="fa-solid fa-eye-slash"></i></span>
            <span class="incorrect"><?php echo $incorrect?></span>
        </div>
        <input type="submit" value="Login">
        <span class="login">Don't have an account? <a href="../workplace">Create account</a></span>
        </form>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/js/all.js"></script>
    <script src="../js/Create_Login.js"></script>
    <script src="../../include_JS/normalHeader.js"></script>
</body>
</html>