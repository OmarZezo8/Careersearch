<?php
session_start();
include "../../../Include files/Workplace_database.php";
$email=$_POST["email"];
$sql=$conn->prepare("SELECT * FROM workers where worker_email='$email'");
$sql->execute();
$rowNom=$sql->rowcount();
if(empty($email)){
    echo "Email can't be empty";
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid Email format";
}elseif( $rowNom > 0 ){
    echo "Email is already used";
}else{
    $_SESSION["worker_verify"]="verify";
    $_SESSION["workermail"]=$email;
    $sql2=$conn->prepare("SELECT * FROM worker_verify where email='$email'");
    $sql2->execute();
    $rowNom2=$sql2->rowcount();
    if($rowNom2>0){
     $sql3=$conn->prepare("DELETE FROM worker_verify WHERE email='$email'");
     $sql3->execute();
     $code=random_int(100000, 999999);
     $stmt = $conn->prepare("INSERT INTO worker_verify (code,email)VALUES ( :code,:email)");
                 $stmt->bindParam(':code', $code);
                 $stmt->bindParam(':email', $email);
                 $stmt->execute();
                 $to=$_SESSION['workerEmail'];
                 $subject="E-mail Verification";
                 $from="from:careersearch.career@gmail.com";
                 mail($to,$subject,$code,$from);
    }else{
     $code=random_int(100000, 999999);
     $stmt = $conn->prepare("INSERT INTO worker_verify (code,email)VALUES ( :code,:email)");
                 $stmt->bindParam(':code', $code);
                 $stmt->bindParam(':email', $email);
                 $stmt->execute();
                 $to=$_SESSION['workerEmail'];
                 $subject="E-mail Verification";
                 $from="from:careersearch.career@gmail.com";
                 mail($to,$subject,$code,$from);
    }
}
?>