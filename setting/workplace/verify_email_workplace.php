<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Verify your Email by writing the code.">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="icon" href="../../img/logo.PNG">
    <title>Verify Email</title>
    <style>
body{
    box-sizing: border-box;
    overflow: hidden;
}
.verify{
    position: absolute;
    top: 36%;
    justify-content: center;
    text-align: center;
    width: 100%;
    font-family: sans-serif;
}
.verify h1{
    font-size: 2em;
    font-weight: 800;
}
.verify input{
    width: 24px;
    border: none;
    border-bottom: 1px #ccc solid;
    outline: none;
    font-size: 20px;
    text-align: center;
    flex-wrap: wrap;
}
.verify input:focus{
    border-bottom: 1px #000 solid;
}
.verify input[type=submit]{
    display: none;
}
@media(max-width:450px){
    .verify h1{
        font-size: 1.3em;
        font-weight: 800;
    }
    .verify h3{
        font-size: 1em;
    }
    .verify input{
        width: 14px;
        font-size: 14px;
    }
}
    </style>
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['workplace_verify'])){
            $sql2=$conn->prepare("SELECT * FROM workplace_verify where email='{$_SESSION['workplacemail']}'");
            $sql2->execute();
            $row=$sql2->fetch();
            $code=$row['code'];
        if($_SERVER['REQUEST_METHOD']=="POST"){
            $inp1=$_POST['inp1'];
            $inp2=$_POST['inp2'];
            $inp3=$_POST['inp3'];
            $inp4=$_POST['inp4'];
            $inp5=$_POST['inp5'];
            $inp6=$_POST['inp6'];
            $input=$inp1.$inp2.$inp3.$inp4.$inp5.$inp6;
            if($input==$code){
                $workplace_password=$_SESSION['workplacePassword'];
                $_SESSION['workplaceEmail']=$_SESSION['workplacemail'];
                $email=$_SESSION['workplaceEmail'];
                $sql=$conn->prepare("UPDATE workplaces SET workplace_email='$email'WHERE workplace_password='$workplace_password'");
                $sql->execute();
                unset($_SESSION['workplace_verify']);
                header("location:edit.php");
            }
        }
    }else{
        header("location:../../Accounts/workplace");
    }
    ?>
    <header><img src="../../img/logo.PNG"></header>

    <div class="verify">
        <h1>Verify you Email</h1>
        <h3>Write the code</h3>
        <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
        <input type="text" name="inp1" id="inp1" oninput="document.getElementById('inp2').focus()" autocomplete="off">
        <input type="text" name="inp2" id="inp2" oninput="document.getElementById('inp3').focus()" autocomplete="off">
        <input type="text" name="inp3" id="inp3" oninput="document.getElementById('inp4').focus()" autocomplete="off">
        <input type="text" name="inp4" id="inp4" oninput="document.getElementById('inp5').focus()" autocomplete="off">
        <input type="text" name="inp5" id="inp5" oninput="document.getElementById('inp6').focus()" autocomplete="off">
        <input type="text" name="inp6" id="inp6" oninput="document.getElementById('btn').click()"  autocomplete="off">
        <input type="submit" id="btn">
        </form>
    </div>
</body>
</html>