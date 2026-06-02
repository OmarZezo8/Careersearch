<?php
session_start();
include "../../../Include files/Workplace_database.php";
if(isset($_POST["gender"])){
    $gender=$_POST['gender'];
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_gender='$gender'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}else{
    echo"Please choose gender";
}
?>