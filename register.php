<?php include("config/db.php"); ?>

<form method="POST">
    <input type="text" name="name" placeholder="Enter Name" required><br>
    <input type="email" name="email" placeholder="Enter Email" required><br>
    <input type="password" name="password" placeholder="Enter Password" required><br>

    <select name="role">
        <option value="mentor">Mentor</option>
        <option value="mentee">Mentee</option>
    </select><br>

    <button name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $role = $_POST['role'];

    mysqli_query($conn, "INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','$pass','$role')");

    echo "Registered Successfully";
}
?>