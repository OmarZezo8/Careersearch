<?php
session_start();
        include "../../Include files/Workplace_database.php";
        $workplace_email=$_SESSION['workplaceEmail'];
        $workplace_password=$_SESSION['workplacePassword'];
            $sql=$conn->prepare("DELETE FROM workplaces WHERE workplace_email='$workplace_email' AND workplace_password='$workplace_password' ");
            session_destroy();
            session_unset();
            $sql->execute();
        
?>