<?php

    session_start();
    include_once "connection.php";


    $f_name=md5(date('YmdHis')).".jpg";
    $file_name="./img/".$f_name;
    move_uploaded_file($_FILES['image']['tmp_name'],$file_name);

    $res=mysqli_query($con,"insert into event set event_name='".$_POST['event_name']."',description='".$_POST['description']."',
    price='".$_POST['price']."',image='".$f_name."'");

    
    header("Location:event.php");
    exit;
  

?>