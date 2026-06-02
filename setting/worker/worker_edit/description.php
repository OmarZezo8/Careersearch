<?php
session_start();
include "../../../Include files/Workplace_database.php";
$description=$_POST["description"];
if(empty($description)){
    echo "Description can't be empty";
}elseif(strlen($description)<50 ){
    echo "Description can't be lessthan 50 characters";
}elseif( strlen($description)>6500 ){
    echo "Description can't be morethan 6500 characters";
}else{
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_description='$description'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
?>