<?php
session_start();
include("config/db.php");

$mentor_id = $_SESSION['user_id'];

if(isset($_POST['add']))
{
    $date = $_POST['date'];
    $time = $_POST['time'];

    mysqli_query($conn,"INSERT INTO availability 
    (mentor_id, available_date, available_time)
    VALUES ('$mentor_id','$date','$time')");

    echo "Slot added";
}
?>

<h2>Add Available Slot</h2>

<form method="POST">
Date: <input type="date" name="date" required><br><br>
Time: <input type="text" name="time" placeholder="Eg: 4:00 PM" required><br><br>
<button name="add">Add Slot</button>
</form>