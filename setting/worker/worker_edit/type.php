<?php
session_start();
include "../../../Include files/Workplace_database.php";
$type=$_POST["Type"];
if(empty($type)){
    echo "Career can't be empty";
}else{
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_type='$type'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
?>