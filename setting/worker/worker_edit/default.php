<?php
session_start();
include "../../../Include files/Workplace_database.php";
$worker_email=$_SESSION['workerEmail'];
$worker_password=$_SESSION['workerPassword'];
$sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password' and worker_email='$worker_email'");
$sql->execute();
$row=$sql->fetch();
if($row['worker_gender']==="Male"){
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_img='male.JPG'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}else{
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_img='female.JPG'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
 ?>