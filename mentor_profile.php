<?php
session_start();
include("config/db.php");

$user_id = $_SESSION['user_id'];

if(isset($_POST['save'])){
    $domain = $_POST['domain'];
    $exp = $_POST['experience'];
    $skills = $_POST['skills'];
    $availability = $_POST['availability'];
    $bio = $_POST['bio'];

    mysqli_query($conn,"INSERT INTO mentors
    (user_id,domain,experience,skills,availability,bio)
    VALUES('$user_id','$domain','$exp','$skills','$availability','$bio')");

    echo "Profile Saved";
}
?>

<form method="POST">
    <input type="text" name="domain" placeholder="Domain"><br>
    <input type="text" name="experience" placeholder="Experience"><br>
    <input type="text" name="skills" placeholder="Skills"><br>
    <input type="text" name="availability" placeholder="Available Time"><br>
    <textarea name="bio" placeholder="Short Bio"></textarea><br>
    <button name="save">Save Profile</button>
</form>