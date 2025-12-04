<?php

    session_start();
    include_once "connection.php";
    $query="update event set event_name='".$_POST['event_name']."',price='".$_POST['price']."',description='".$_POST['description']."' 
    where event_id='".$_POST['event_id']."'";

    $res=mysqli_query($con,$query);

    header("Location:event.php");

?>