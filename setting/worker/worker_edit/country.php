<?php
session_start();
include "../../../Include files/Workplace_database.php";
$country=$_POST["counrty"];
if($country=="country"){
    echo "Please choose a country";
}else{
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_country='$country'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
?>
