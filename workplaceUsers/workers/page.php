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
    <title>Worker page</title>
</head>
<body>
<?php
    if(isset($_SESSION['workplace'])&&isset($_GET['id'])){
        include "../../Include files/Workplace_database.php";
        $sec="";
        $gender="";
        $desc_background="";
        $cert_background="";
        $skill_background="";
        $id=$_GET['id'];
        $sql=$conn->prepare("SELECT * FROM workers where id='$id'");
        $sql->execute();
        $row=$sql->fetch();
        $rownom=$sql->rowcount();
        if($rownom<1){header("location:../workers");}
        $sql2=$conn->prepare("SELECT * FROM skills where id='$id'");
        $sql2->execute();
        $skill=$sql2->fetchall();
        $skill_nom=$sql2->rowcount();
        $sql3=$conn->prepare("SELECT * FROM certificates where id='$id'");
        $sql3->execute();
        $cert=$sql3->fetchall();
        $cert_nom=$sql3->rowcount();
        if($row['worker_gender']=="Male"){
            $gender="<span><i class='fa-solid fa-person'></i></span>";
        }else{
            $gender="<span><i class='fa-solid fa-person-dress'></i></span>";
        }
        if($_GET['information']=="description"){
            $desc_background="rgba(0, 0, 0, .3)";
            $sec='<div class="box description">
            <h3>Description</h3>
            <p>'.$row["worker_description"].'</p>
            </div>';
        }elseif($_GET['information']=="certificates"){
            $cert_background="rgba(0, 0, 0, .3)";
            if($cert_nom>0){
            foreach($cert as $cert){
                $sec.="<div class='certificate'>
                <a href='certificate.php?id=".$cert['id_cert']."&user_id=$id'>
                <img src='../../Uploaded_img/".$cert['img']."'>
                <h3>".$cert['title']."</h3>
                </a>
            </div>";
            }
        }else{
            $sec="<h3 style='text-align:center;margin-top:15px'>No certificates</h3>";
        }
        }elseif($_GET['information']=="skills"){
            $skill_background="rgba(0, 0, 0, .3)";
            if($skill_nom>0){
            foreach($skill as $skill){
                $sec.="<div class='box skll' style='margin-top:10px'>
                    <h3>".$skill['title']."</h3>
                    <p>".$skill['about']."</p>
                    </div>";
            }
        }else{
            $sec="<h3 style='text-align:center;margin-top:15px'>No skills</h3>";
        }
        }else{
            header("location:?id=$id&information=description");
        }
        }elseif(isset($_SESSION['workplace'])&&!isset($_GET['id'])){
            header("location:../../workers");
        }elseif(isset($_SESSION['worker'])){
            header("location:../../workerUsers/workers");
        }else{
            header("location:../../registration/workplace/login.php");
        }
    ?>
       <header>
        <img src="../../Uploaded_img/<?php echo $row['worker_img'];?>">
        <h1><?php echo $row['worker_name'];?></h1>
        <p><?php echo $row['worker_type'];?></p>
    </header>
    <div class="mainSec">
        <div class="firstSec">
            <h1>About</h1>
            <div class="part">
                <?php echo $gender?>
                <p><?php echo $row['worker_gender'];?></p>
            </div>
            <div class="part">
                <span><i class="fa-solid fa-flag"></i></span>
                <p class="break"><?php echo $row['worker_country'];?></p>
            </div>
            <a href="mailto:<?php echo $row['worker_email']?>" class="mail"><span><i class="fa-solid fa-at"></i></span> Mail</a>
        </div>
        <div class="SecondSec">
            <div class="links">
                <a href="?id=<?php echo $id;?>&information=description" style="background:<?php echo $desc_background;?>">Description</a>
                <a href="?id=<?php echo $id;?>&information=certificates" style="background:<?php echo $cert_background;?>">Certificates</a>
                <a href="?id=<?php echo $id;?>&information=skills" style="background:<?php echo $skill_background;?>">Skills</a>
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
            <h4>Workplace account</h4>
            </a>
        </div>
        <div class="container">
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
        <div class="container active">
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