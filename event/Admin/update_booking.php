<?php
include_once "connection.php";

if(isset($_GET['id']) && isset($_GET['status'])) {

    $id = $_GET['id'];
    $status = $_GET['status'];

    // Update booking status
    mysqli_query($con, "UPDATE booking SET booking_status='$status' WHERE booking_id='$id'");

    // Redirect back
    header("location: booking.php");
    exit();
}
else {
    echo "Invalid Request!";
}
?>
