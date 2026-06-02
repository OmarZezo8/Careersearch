<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login your workplace account and search for workers.">
    <title>Login Worker account</title>
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="stylesheet" href="../css/Create_Login.css">
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['worker'])){
        header("location:../../Accounts/worker/");
    }elseif(isset($_SESSION['workplace'])){
        header("location:../../Accounts/workplace/");
    }
    $worker_email=$worker_password=$incorrect="";
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $worker_email=$_POST['Worker_email'];
        $worker_password=$_POST["Worker_password"];
        $sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password' and worker_email='$worker_email'");
        $sql->execute();
        $rownom=$sql->rowcount();
        if($rownom>0){
            $_SESSION['workerEmail']=$worker_email;
            $_SESSION['workerPassword']=$worker_password;
            $_SESSION["worker"]="worker";
            header("location:../../Accounts/worker/");
        }else{
            $incorrect="Incorrect Email or password";
        }
    }
    ?>
    <header><img src="../../img/logo.PNG"></header>
    <section class="login_page">
        <h1>Login Worker account</h1>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post" >
        <div class="area login_inp">
            <input type="text" name="Worker_email" placeholder="Worker E-mail"  value="<?php echo $worker_email?>">
        </div>
        <div class="area login_inp">
            <input type="password" name="Worker_password" id="pass" placeholder="Worker password" autocomplete="off">
            <span class="eye" onclick="show()"><i class="fas fa-eye eye"></i></span>
            <span class="eye-slash" onclick="show()"><i class="fa-solid fa-eye-slash"></i></span>
            <span class="incorrect"><?php echo $incorrect?></span>
        </div>
        <input type="submit" value="Login">
        <span class="login">Don't have an account? <a href="../worker">Create account</a></span>
        </form>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta2/js/all.js"></script>
    <script src="../js/Create_Login.js"></script>
    <script src="../../include_JS/normalHeader.js"></script>
</body>
</html>