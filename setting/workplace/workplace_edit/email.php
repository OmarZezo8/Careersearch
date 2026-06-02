<?php
session_start();
include "../../../Include files/Workplace_database.php";
$email=$_POST["email"];
$sql=$conn->prepare("SELECT * FROM workplaces where workplace_email='$email'");
$sql->execute();
$rowNom=$sql->rowcount();
if(empty($email)){
    echo "Email can't be empty";
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid Email format";
}elseif( $rowNom > 0 ){
    echo "Email is already used";
}else{
    $_SESSION["workplace_verify"]="verify";
    $_SESSION["workplacemail"]=$email;
    $sql2=$conn->prepare("SELECT * FROM workplace_verify where email='$email'");
    $sql2->execute();
    $rowNom2=$sql2->rowcount();
    if($rowNom2>0){
     $sql3=$conn->prepare("DELETE FROM workplace_verify WHERE email='$email'");
     $sql3->execute();
     $code=random_int(100000, 999999);
     $stmt = $conn->prepare("INSERT INTO workplace_verify (code,email)VALUES ( :code,:email)");
                 $stmt->bindParam(':code', $code);
                 $stmt->bindParam(':email', $email);
                 $stmt->execute();
                 $to=$_SESSION['workplaceEmail'];
                 $subject="E-mail Verification";
                 $from="from:careersearch.career@gmail.com";
                 mail($to,$subject,$code,$from);
    }else{
     $code=random_int(100000, 999999);
     $stmt = $conn->prepare("INSERT INTO workplace_verify (code,email)VALUES ( :code,:email)");
                 $stmt->bindParam(':code', $code);
                 $stmt->bindParam(':email', $email);
                 $stmt->execute();
                 $to=$_SESSION['workplaceEmail'];
                 $subject="E-mail Verification";
                 $from="from:careersearch.career@gmail.com";
                 mail($to,$subject,$code,$from);
}
}
?>