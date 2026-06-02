<?php
session_start();
include "../../Include files/Workplace_database.php";
$error="";
$title=$_POST['title'];
$worker_email=$_SESSION['workerEmail'];
$worker_password=$_SESSION['workerPassword'];
$sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password' and worker_email='$worker_email'");
$sql->execute();
$row=$sql->fetch();
$id=$row['id'];
$id_cert=time();
if(empty($title)){
    $error="Certificate title can't be empty";
}elseif(!isset($_SESSION['img'])){
    $error="You must upload a certificate";
}
if(empty($error)){
    $img=$_SESSION['img'];
    $stmt = $conn->prepare("INSERT INTO certificates (id ,id_cert,title, img)
    VALUES (:id,:id_cert, :title,:img)");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':id_cert', $id_cert);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':img', $img);
    $stmt->execute();
    unset($_SESSION['img']);
}else{
    echo $error;
}
?>