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
    <link rel="stylesheet" href="../../include_css/pages.css">
    <title>Workplace page</title>
</head>
<body>
<?php
    if(isset($_SESSION['workplace'])&&isset($_GET['id'])){
        include "../../Include files/Workplace_database.php";
        $sec="";
        $desc_background="";
        $jobs_background="";
        $id=$_GET['id'];
        $sql=$conn->prepare("SELECT * FROM workplaces where id='$id'");
        $sql->execute();
        $row=$sql->fetch();
        $sql2=$conn->prepare("SELECT * FROM jobs where id='$id'");
        $sql2->execute();
        $job=$sql2->fetchall();
        $job_nom=$sql2->rowcount();
        if($_GET['information']=="description"){
            $desc_background="rgba(0, 0, 0, .3)";
            $sec='<div class="box description">
            <h3>Description</h3>
            <p>'.$row["workplace_description"].'</p>
            </div>';
        }elseif($_GET['information']=="neededJobs"){
            $jobs_background="rgba(0, 0, 0, .3)";
        if($job_nom>0){
            foreach($job as $job){
                $sec.="<div class='box skll' style='margin-top:10px'>
                <h3>".$job['title']."</h3>
                <p>".$job['about']."</p>
                </div>";
            }
        }else{
            $sec="<h3 style='text-align:center;margin-top:15px'>No needed jobs</h3>";
        }
    }else{
        header("location:?id=$id&information=description");
    }
        $rownom=$sql->rowcount();
        if($rownom<1){header("location:../workplaces");}
    }elseif( isset($_SESSION['workplace'])&&!isset($_GET['id'])){
        header("location:../workplaces");
    }elseif(isset($_SESSION['worker'])){
        header("location:../../workerUsers/workplaces");
    }else{
        header("location:../../registration/workplace/login.php");
    }
    ?>
       <header>
        <img src="../../Uploaded_img/<?php echo $row['workplace_img'];?>">
        <h1><?php echo $row['workplace_name'];?></h1>
        <p><?php echo $row['workplace_type'];?></p>
    </header>
    <div class="mainSec">
        <div class="firstSec">
            <h1>About</h1>
            <div class="part">
                <span><i class="fa-solid fa-flag"></i></span>
                <p class="break"><?php echo $row['workplace_country'];?></p>
            </div>
            <a href="mailto:<?php echo $row['workplace_email']?>" class="mail"><span><i class="fa-solid fa-at"></i></span> Mail</a>
        </div>
        <div class="SecondSec">
            <div class="links">
                <a href="?id=<?php echo $id;?>&information=description" style="background:<?php echo $desc_background;?>">Description</a>
                <a href="?id=<?php echo $id;?>&information=neededJobs" style="background:<?php echo $jobs_background;?>">Needed jobs</a>

            </div>
            <div class="part">
                <?php echo $sec;?>
            </div>
        </div>
    </div>
    <footer>
        <div class="container">
            <a href="../../Accounts/workplace">
            <span><i class="fas fa-user-circle"></i></span>
            <h4>Work account</h4>
            </a>
        </div>
        <div class="container active">
            <a href="../workplaces">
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
            <a href="../workers">
            <span><i class="fas fa-users"></i></span>
            <h4>Workers</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../setting/workplace/">
            <span><i class="fas fa-cog"></i></span>
            <h4>Setting</h4>
            </a>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
</html>