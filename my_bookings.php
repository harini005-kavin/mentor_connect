<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentee')
{
    header("Location: login.php");
    exit();
}

$mentee_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
</head>
<body>

<h2>My Session Bookings</h2>

<?php
$query = "
SELECT bookings.*, users.name AS mentor_name
FROM bookings
JOIN users ON bookings.mentor_id = users.id
WHERE bookings.mentee_id = '$mentee_id'
ORDER BY bookings.id DESC
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        echo "<hr>";
        echo "<p><b>Mentor:</b> " . $row['mentor_name'] . "</p>";
        echo "<p><b>Date:</b> " . $row['booking_date'] . "</p>";
        echo "<p><b>Time:</b> " . $row['booking_time'] . "</p>";
        echo "<p><b>Status:</b> " . $row['status'] . "</p>";
    }
}
else
{
    echo "No bookings found.";
}
?>

</body>
</html>