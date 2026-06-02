<?php
session_start();
include "../../../Include files/Workplace_database.php";
$country=$_POST["counrty"];
if($country=="country"){
    echo "Please choose a country";
}else{
    $workplace_email=$_SESSION['workplaceEmail'];
    $workplace_password=$_SESSION['workplacePassword'];
    $sql=$conn->prepare("UPDATE workplaces SET workplace_country='$country'WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password'");
    $sql->execute();
}
?>
