<?php
session_start();
include "../../../Include files/Workplace_database.php";
$password=$_POST["Password"];
$sql=$conn->prepare("SELECT * FROM workplaces where workplace_password='$password'");
$sql->execute();
$rowNom=$sql->rowcount();
if(strlen($password)<8){
    echo "Password can't be lessthan 8 characters";
}elseif(ctype_digit($password)=="true"){
    echo "Password must contain at least one letter";  
}elseif(ctype_alpha($password)=="true"){
    echo "Password must contain at least one number";
}elseif( $rowNom > 0 ){
    echo "Password  is already used";
}else{
    $workplace_email=$_SESSION['workplaceEmail'];
    $_SESSION['workplacePassword']=$password;
    $sql=$conn->prepare("UPDATE workplaces SET workplace_password='$password'WHERE workplace_email='$workplace_email'");
    $sql->execute();

}
?>