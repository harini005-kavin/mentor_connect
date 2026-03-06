<?php
session_start();
include("config/db.php");

$result = mysqli_query($conn,
"SELECT mentors.*, users.name 
 FROM mentors 
 JOIN users ON mentors.user_id = users.id");
?>

<h2>Available Mentors</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

    <h3><?php echo $row['name']; ?></h3>
    <p><b>Domain:</b> <?php echo $row['domain']; ?></p>
    <p><b>Experience:</b> <?php echo $row['experience']; ?></p>
    <p><b>Skills:</b> <?php echo $row['skills']; ?></p>
    <p><b>Available:</b> <?php echo $row['availability']; ?></p>
    <p><b>Bio:</b> <?php echo $row['bio']; ?></p>

    <a href="book_session.php?mentor_id=<?php echo $row['user_id']; ?>">
        Book Session
    </a>

    <hr>

<?php } ?>