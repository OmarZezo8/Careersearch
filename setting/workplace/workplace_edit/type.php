<?php
session_start();
include "../../../Include files/Workplace_database.php";
$type=$_POST["Type"];
if(empty($type)){
    echo "Type can't be empty";
}else{
    $workplace_email=$_SESSION['workplaceEmail'];
    $workplace_password=$_SESSION['workplacePassword'];
    $sql=$conn->prepare("UPDATE workplaces SET workplace_type='$type'WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password'");
    $sql->execute();
}
?>