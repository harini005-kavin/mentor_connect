<?php

session_start();

if($_SESSION['role'] != "mentee"){
    header("Location: login.php");
}
?>

<h2>Welcome Mentee <?php echo $_SESSION['name']; ?></h2>
<a href="view_mentors.php">View Mentors</a>
<a href="my_bookings.php">My Bookings</a>
<a href="logout.php">Logout</a>