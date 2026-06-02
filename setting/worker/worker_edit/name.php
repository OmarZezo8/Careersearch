<?php
session_start();
include "../../../Include files/Workplace_database.php";
$name=$_POST["Worker_name"];
$name_error="";
if(empty($name)){
    $name_error="Name can't be empty";
    echo $name_error;
}else{
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_name='$name'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
?>
