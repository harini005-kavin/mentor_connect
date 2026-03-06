<?php
$conn = mysqli_connect("localhost", "root", "", "mentor_connect");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>