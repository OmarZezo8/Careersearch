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
    <link rel="stylesheet" href="../css/VerifyEmail.css">
    <link rel="stylesheet" href="../../include_css/normalHeader.css">
    <link rel="icon" href="../../img/logo.PNG">
    <title>Verify Email</title>
</head>
<body>
    <?php
    include "../../Include files/Workplace_database.php";
    if(isset($_SESSION['worker'])&&isset($_SESSION['workerEmail'])&&isset($_SESSION['workerPassword'])){
        header("location:../../Accounts/worker/");
    }elseif(isset($_SESSION['workplace'])&&isset($_SESSION['workplaceEmail'])&&isset($_SESSION['workplacePassword'])){
        header("location:../../Accounts/workplace/");
    }elseif(!isset($_SESSION['worker'])&&!isset($_SESSION['workerEmail'])&&!isset($_SESSION['workerPassword'])){
        header("location:login.php");
    }
    $sql=$conn->prepare("SELECT * FROM worker_verify where email='{$_SESSION['workerEmail']}'");
    $sql->execute();
    $row=$sql->fetch();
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
            $_SESSION['worker']="worker";
            $stmt = $conn->prepare("INSERT INTO workers (id ,worker_name, worker_password,worker_email,worker_type,worker_description,worker_country,worker_gender,worker_img)
            VALUES (:id, :worker_name,:worker_password, :worker_email,:worker_type,:worker_description,:worker_country,:worker_gender,:worker_img)");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':worker_name', $worker1name);
            $stmt->bindParam(':worker_password', $worker1password);
            $stmt->bindParam(':worker_email', $worker1email);
            $stmt->bindParam(':worker_type', $worker1type);
            $stmt->bindParam(':worker_description', $worker1description);
            $stmt->bindParam(':worker_country', $worker1country);
            $stmt->bindParam(':worker_gender', $worker1gender);
            $stmt->bindParam(':worker_img', $worker1img);

            $id=time();
            $worker1name=$_SESSION['workerName'];
            $worker1password=$_SESSION['workerPassword'];
            $worker1email=$_SESSION['workerEmail'];
            $worker1type=$_SESSION['workerType'];
            $worker1description=$_SESSION['workerDescription'];
            $worker1country=$_SESSION['workerCountry'];
            $worker1gender=$_SESSION['workerGender'];
            $worker1img=$_SESSION['workerImg'];
            $stmt->execute();
           header("location:../../Accounts/worker/");
    }
}
    ?>
    <header><img src="../../img/logo.PNG"></header>

    <div class="verify">
        <h1>Verify your Email</h1>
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
        <button onclick=workplace_resend()>Resend code</button>
    </div>

</body>
</html>