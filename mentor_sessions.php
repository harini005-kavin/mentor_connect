<?php
session_start();
include("config/db.php");

// 🔒 Check mentor login
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'mentor')
{
    header("Location: login.php");
    exit();
}

$mentor_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Requests</title>
</head>
<body>

<h2>Session Requests</h2>

<?php
$query = "
SELECT bookings.*, users.name AS mentee_name
FROM bookings
JOIN users ON bookings.mentee_id = users.id
WHERE bookings.mentor_id = '$mentor_id'
ORDER BY bookings.id DESC
";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
        echo "<hr>";
        echo "<p><b>Mentee:</b> " . $row['mentee_name'] . "</p>";
        echo "<p><b>Date:</b> " . $row['booking_date'] . "</p>";
        echo "<p><b>Time:</b> " . $row['booking_time'] . "</p>";
        echo "<p><b>Status:</b> " . $row['status'] . "</p>";

        if($row['status'] == 'Pending')
        {
?>
            <form method="POST" action="update_booking.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="action" value="accept">
                <button type="submit">Accept</button>
            </form>

            <form method="POST" action="update_booking.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="action" value="reject">
                <button type="submit">Reject</button>
            </form>
<?php
        }
    }
}
else
{
    echo "<p>No session requests found.</p>";
}
?>

</body>
</html>