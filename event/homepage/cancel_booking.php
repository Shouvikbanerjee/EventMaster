<?php

    session_start();
    include_once "connection.php";

    $value="Reject";
    $res=mysqli_query($con,"update booking set booking_status='".$value."' where booking_id='".$_GET['booking_id']."'");



    header("Location:booking.php");
    exit;

?>