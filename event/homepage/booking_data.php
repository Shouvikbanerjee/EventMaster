<?php
    session_start();
    include_once "connection.php";

    $value="Pending";

    $res=mysqli_query($con,"insert into booking set event_id='".$_POST['event_id']."',user_id='".$_POST['user_id']."',address='".$_POST['location']."',
    date='".$_POST['date']."',time='".$_POST['time']."',booking_status='$value'");


    header("Location:booking.php");


?>