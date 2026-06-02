<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="You can find more workers and search for workers name or country or type.">
    <link rel="icon" href="../../img/logo.PNG">
    <link rel="stylesheet" href="../../include_css/footer.css">
    <link rel="stylesheet" href="../../include_css/users.css">
    <title>Worker users</title>
</head>
<body>
    <?php
    if(isset($_SESSION['worker'])){
        include "../../Include files/Workplace_database.php";
        $users="";
        $search="";
        $sql="";
        $mes="";
        $err="";
        if($_SERVER['REQUEST_METHOD']=="POST"){
            $name=$_POST['name'];
            $career=$_POST['career'];
            $country=$_POST['country'];
            if(empty($name)){
                $name=`worker_name`;
            }
            if(empty($country)){
                $country=`worker_country`;
            }
            if(empty($career)){
                $career=`worker_type`;
            }
            $sql=$conn->prepare("SELECT * FROM workers WHERE (NOT worker_email='{$_SESSION['workerEmail']}' AND NOT worker_password='{$_SESSION['workerPassword']}') AND worker_name LIKE '$name%' AND  worker_type LIKE '$career%' AND worker_country LIKE '$country%' ");
        }else{
            $sql=$conn->prepare("SELECT * FROM workers WHERE NOT worker_email='{$_SESSION['workerEmail']}' AND NOT worker_password='{$_SESSION['workerPassword']}'");
        }
        $sql->execute();
        $row=$sql->fetchall();
        $count=$sql->rowCount();
        if($count>0){
            foreach($row as $row){
                $users .= '<div class="account">
                <a href="page.php?id='.$row['id'].'">
                <img src="../../Uploaded_img/'. $row['worker_img'].'">
                <h3>'. $row['worker_name'].'</h3>
                <p>'. $row['worker_type'].'</p>
                </a>
            </div>';
            }
        }else{
            $mes="No workers found";
        }
    }elseif(isset($_SESSION['workplace'])){
        header("location:../../workplaceUsers/workers");
    }else{
        header("location:../../registration/worker/login.php");
    }
    ?>
    <header>
        <img src="../../img/logo.PNG">
            <form action="<?php $_SERVER['PHP_SELF']?> " method="post">
            <input type="text" name="name" placeholder="Name">
            <input type="text" name="country" placeholder="Country">
            <input type="text" name="career" placeholder="Career">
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
            <a href="../../Accounts/worker">
            <span><i class="fas fa-user-circle"></i></span>
            <h4>Account</h4>
            </a>
        </div>
        <div class="container">
            <a href="../workplaces">
            <span><i class="fas fa-briefcase"></i></span>
            <h4>Workplaces</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../home/worker?description=workplace">
            <span><i class="fas fa-home-lg-alt"></i></span>
            <h4>Home</h4>
            </a>
        </div>
        <div class="container active">
            <a href="">
            <span><i class="fas fa-users"></i></span>
            <h4>Workers</h4>
            </a>
        </div>
        <div class="container">
            <a href="../../setting/worker/">
            <span><i class="fas fa-cog"></i></span>
            <h4>Setting</h4>
            </a>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js" integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="../../include_JS/normalHeader.js"></script>
</body>
</html>