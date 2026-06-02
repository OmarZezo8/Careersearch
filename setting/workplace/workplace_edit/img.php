<?php
session_start();
include "../../../Include files/Workplace_database.php";
$workplace_img=$_FILES["Workplace_img"]["name"];
$workplace_Tmp =$_FILES["Workplace_img"]["tmp_name"];
if(empty($workplace_img)){
    echo"Image can't be empty";
}else{
    $workplaceImgName="workplace"."_".rand(1,100000)."_".$workplace_img;
    move_uploaded_file( $workplace_Tmp ,"../../../Uploaded_img/" . $workplaceImgName);
    $workplace_email=$_SESSION['workplaceEmail'];
    $workplace_password=$_SESSION['workplacePassword'];
    $sql=$conn->prepare("UPDATE workplaces SET workplace_img='$workplaceImgName'WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password'");
    $sql->execute();
}
 ?>