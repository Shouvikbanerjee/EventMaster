<?php

    session_start();
    include_once "connection.php";
    $query="delete from event where event_id='".$_POST['event_id']."'";

    $res=mysqli_query($con,$query);

    header("Location:event.php");
    

?>