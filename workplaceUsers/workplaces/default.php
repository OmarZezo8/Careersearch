<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="You can find more workplaces and search for workplace name or country or type.">
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/footer.css">
    <link rel="stylesheet" href="../../include_css/users.css">
    <title>Workplace users</title>
</head>
<body>
<?php
    if(isset($_SESSION['workplace'])){
        include "../../Include files/Workplace_database.php";
        $users="";
        $search="";
        $sql="";
        $mes="";
        $err="";
        if($_SERVER['REQUEST_METHOD']=="POST"){
            $name=$_POST['name'];
            $type=$_POST['type'];
            $country=$_POST['country'];
            if(empty($name)){
                $name=`workplace_name`;
            }
            if(empty($country)){
                $country=`workplace_country`;
            }
            if(empty($type)){
                $type=`workplace_type`;
            }
            $sql=$conn->prepare("SELECT * FROM workplaces WHERE (workplace_name LIKE '$name%' AND  workplace_type LIKE '$type%' AND workplace_country LIKE '$country%') AND (NOT workplace_email='{$_SESSION['workplaceEmail']}' AND NOT workplace_password='{$_SESSION['workplacePassword']}') ");
        }else{
            $sql=$conn->prepare("SELECT * FROM workplaces WHERE NOT workplace_email='{$_SESSION['workplaceEmail']}' AND NOT workplace_password='{$_SESSION['workplacePassword']}'");
        }
        $sql->execute();
        $row=$sql->fetchall();
        $count=$sql->rowCount();
        if($count>0){
            foreach($row as $row){
                $users .= '<div class="account">
                <a href="page.php?id='.$row['id'].'">
                <img src="../../Uploaded_img/'. $row['workplace_img'].'">
                <h3>'. $row['workplace_name'].'</h3>
                <p>'. $row['workplace_type'].'</p>
                </a>
            </div>';
            }
        }else{
            $mes="No workplaces found";
        }
    }elseif(isset($_SESSION['worker'])){
        header("location:../../workerUsers/workplaces/");
    }else{
        header("location:../../registration/workplace/login.php");
    }
    ?>
    <header>
        <img src="../../img/logo.PNG">
            <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
            <input type="text" name="name" placeholder="Name">
            <input type="text" name="country" placeholder="Country">
            <input type="text" name="type" placeholder="Type">
            <button type="submit"><i class="fas fa-search"></i></button>
            </form>
    </header>
    <h4 class="mes"><?php echo $mes;?></h4>
    <div class="users">
        <?php
        echo $users;
        ?>
    </div>
    <footer>
        <div class="container">
            <a href="../../Accounts/workplace">
            <span><i class="fas fa-user-circle"></i></span>
            <h4>Account</h4>
            </a>
        </div>
        <div class="container active">
            <a href="">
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
    <script src="../../include_JS/normalHeader.js"></script>
</body>
</html>