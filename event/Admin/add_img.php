<?php

    session_start();
    include_once "connection.php";


    $f_name=md5(date('YmdHis')).".jpg";
    $file_name="./img/".$f_name;
    move_uploaded_file($_FILES['image']['tmp_name'],$file_name);

    $res=mysqli_query($con,"insert into gallery set img_name='".$_POST['img_name']."',image='".$f_name."'");

    
    header("Location:gallery.php");
    exit;
  

?>