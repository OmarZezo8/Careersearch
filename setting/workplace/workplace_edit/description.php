<?php
session_start();
include "../../../Include files/Workplace_database.php";
$description=$_POST["description"];
if(empty($description)){
    echo "Description can't be empty";
}elseif(strlen($description)<100 ){
    echo "Description can't be lessthan 100 characters";
}elseif( strlen($description)>6500 ){
    echo "Description can't be morethan 6500 characters";
}else{
    $workplace_email=$_SESSION['workplaceEmail'];
    $workplace_password=$_SESSION['workplacePassword'];
    $sql=$conn->prepare("UPDATE workplaces SET workplace_description='$description'WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password'");
    $sql->execute();
}
?>