<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/footer.css">
    <link rel="stylesheet" href="../../include_css/certificate.css">
    <title>Certificate</title>
</head>
<body>
    <?php
    if(isset($_SESSION['workplace'])&&isset($_GET['id'])){
    include "../../Include files/Workplace_database.php";
    $user_id=$_GET['user_id'];
    $id=$_GET['id'];
    $sql=$conn->prepare("SELECT * FROM certificates where id_cert='$id'");
    $sql->execute();
    $cert=$sql->fetch();
    }elseif(isset($_SESSION['worker'])){
        header("location:../worker/");
    }elseif(isset($_SESSION['workplace'])&&!isset($_GET['id']) or isset($_SESSION['workplace'])&&empty($_GET['id'])){
        header("location:page.php?id=$user_id&information=certificates");
    }else{
        header("location:../../registration/workplace/login.php");
    }
    ?>
        <header>
        <a href="page.php?id=<?php echo $user_id;?>&information=certificates"><i class="fas fa-arrow-left"></i></a>
        <h3><?php echo $cert['title']?></h3>
        </header>
        <div class="body">
            <img src="../../Uploaded_img/<?php echo $cert['img']?>">
        </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../js/accounts.js"></script>
</body>
</html>