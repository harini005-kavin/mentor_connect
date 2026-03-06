<?php
session_start();

if($_SESSION['role'] != "mentor"){
    header("Location: login.php");
}
?>

<h2>Welcome Mentor <?php echo $_SESSION['name']; ?></h2>
<a href="mentor_profile.php">Create / Update Profile</a>
<a href="mentor_sessions.php">View Session Requests</a>
<a href="add_availability.php">Add Availability</a>
<a href="logout.php">Logout</a>
