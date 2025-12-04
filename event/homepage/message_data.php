<?php
    session_start();
    include_once "connection.php";

    $res=mysqli_query($con,"insert into message set name='".$_POST['name']."',email='".$_POST['email']."',subject='".$_POST['subject']."',
    message='".$_POST['message']."'");

   
    header("Location:index.php#contact");


?>