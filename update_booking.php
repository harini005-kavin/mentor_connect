<?php
session_start();
include("config/db.php");

if(isset($_POST['booking_id']) && isset($_POST['action']))
{
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];

    if($action == "accept")
    {
        $status = "Accepted";
    }
    else
    {
        $status = "Rejected";
    }

    mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE id='$booking_id'");

    header("Location: mentor_sessions.php");
    exit();
}
?>