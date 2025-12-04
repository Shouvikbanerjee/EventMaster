<?php

    session_start();
    include_once "connection.php";
    $query="delete from gallery where gallery_id='".$_POST['gallery_id']."'";

    $res=mysqli_query($con,$query);

    header("Location:gallery.php");
    

?>