<?php
session_start();
include "../../../Include files/Workplace_database.php";
$worker_img=$_FILES["Worker_img"]["name"];
$worker_Tmp =$_FILES["Worker_img"]["tmp_name"];
if(empty($worker_img)){
    echo"Image can't be empty";
}else{
    $workerImgName="worker"."_".rand(1,100000)."_".$worker_img;
    move_uploaded_file( $worker_Tmp ,"../../../Uploaded_img/" . $workerImgName);
    $worker_email=$_SESSION['workerEmail'];
    $worker_password=$_SESSION['workerPassword'];
    $sql=$conn->prepare("UPDATE workers SET worker_img='$workerImgName'WHERE worker_email='$worker_email' AND worker_password='$worker_password'");
    $sql->execute();
}
 ?>