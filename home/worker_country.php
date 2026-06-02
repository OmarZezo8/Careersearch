<?php
include "../Include files/Workplace_database.php";
$country=$_POST['country'];
$mes="";
$post="";
$sql=$conn->prepare("SELECT * FROM workers WHERE worker_country='$country' ORDER BY rand() ");
$sql->execute();
$row=$sql->fetchall();
$count=$sql->rowCount();
if($count>0){
    foreach($row as $row){
        $post .= 
        '<div class="posts">
        <a href="../../workerUsers/workers/page.php?id='.$row['id'].'"><img src="../../Uploaded_img/'. $row['worker_img'].'"><h3>'.$row['worker_name'].'</h3></a>
        <p class="description">'.$row['worker_description'].'</p>
        </div>';
    }
}else{
    $mes='<h4 style="text-align:center">No descriptions found</h4>';
}
    if(empty($mes)){
        echo $post;
    }else{
        echo $mes;
    }
?>