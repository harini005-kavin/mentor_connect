<?php
session_start();
include("config/db.php");

$mentor_id = $_GET['mentor_id'];

// fetch mentor slots
$slots = mysqli_query($conn,
"SELECT * FROM availability WHERE mentor_id='$mentor_id'");

// booking insert
if(isset($_POST['book']))
{
    $date = $_POST['date'];
    $time = $_POST['time'];
    $mentee_id = $_SESSION['user_id'];

    mysqli_query($conn,
    "INSERT INTO bookings(mentor_id, mentee_id, date, time, status)
     VALUES('$mentor_id','$mentee_id','$date','$time','Pending')");

    echo "Session booked successfully";
}
?>

<h2>Book Session</h2>

<form method="POST">

<select name="date" required>
<option value="">Select Date</option>

<?php while($row=mysqli_fetch_assoc($slots)) { ?>
<option value="<?php echo $row['available_date']; ?>">
<?php echo $row['available_date']; ?>
</option>
<?php } ?>

</select>

<br><br>

<select name="time" required>
<option value="">Select Time</option>

<?php
$slots2 = mysqli_query($conn,
"SELECT * FROM availability WHERE mentor_id='$mentor_id'");

while($row=mysqli_fetch_assoc($slots2)) { ?>

<option value="<?php echo $row['available_time']; ?>">
<?php echo $row['available_time']; ?>
</option>

<?php } ?>

</select>

<br><br>

<button type="submit" name="book">Confirm Booking</button>

</form>