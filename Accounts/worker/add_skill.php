<?php
session_start();
include "../../Include files/Workplace_database.php";
$error="";
$title=$_POST['name'];
$about=$_POST['about'];
$worker_email=$_SESSION['workerEmail'];
$worker_password=$_SESSION['workerPassword'];
$sql=$conn->prepare("SELECT * FROM workers where worker_password='$worker_password' and worker_email='$worker_email'");
$sql->execute();
$row=$sql->fetch();
$id=$row['id'];
$id_skill=time();
if(empty($title)){
    $error="Skill title can't be empty";
}elseif(empty($about)){
    $error="About skill can't be empty";
}
if(empty($error)){
    $stmt = $conn->prepare("INSERT INTO skills (id ,id_skill,title, about)
    VALUES (:id,:id_skill, :title,:about)");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':id_skill', $id_skill);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':about', $about);
    $stmt->execute();
}else{
    echo $error;
}
?>