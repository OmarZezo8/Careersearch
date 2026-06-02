<?php
    session_start();
    include "../../Include files/Workplace_database.php";
    $email=$_SESSION['workplaceEmail'];
    $code=random_int(100000, 999999);
    $sql = $conn->prepare("UPDATE `workplace_verify` SET `code`='$code',`email`='$email'");
    $sql->execute();
    $to=$email;
    $subject="E-mail Verification";
    $from="from:careersearch.career@gmail.com";
    mail($to,$subject,$code,$from);
?>