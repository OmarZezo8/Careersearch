<?php
session_start();
include "../../../Include files/Workplace_database.php";
$name=$_POST["Workplace_name"];
$name_error="";
if(empty($name)){
    $name_error="Name can't be empty";
    echo $name_error;
}else{
    $workplace_email=$_SESSION['workplaceEmail'];
    $workplace_password=$_SESSION['workplacePassword'];
    $sql=$conn->prepare("UPDATE workplaces SET workplace_name='$name'WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password'");
    $sql->execute();
}
?>