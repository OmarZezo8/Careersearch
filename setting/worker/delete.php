<?php
session_start();
        include "../../Include files/Workplace_database.php";
            $worker_email=$_SESSION['workerEmail'];
            $worker_password=$_SESSION['workerPassword'];
            $sql=$conn->prepare("DELETE FROM workers WHERE worker_email='$worker_email' AND worker_password='$worker_password' ");
            $sql->execute();
            session_destroy();
        
?>