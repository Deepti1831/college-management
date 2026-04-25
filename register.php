<?php
include 'db.php';

if(isset($_POST['register'])){
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(email,password) VALUES('$email','$pass')");
    header("Location: index.php");
}
?>

<form method="POST">
<h2>Register</h2>
<input type="email" name="email" required>
<input type="password" name="password" required>
<button name="register">Register</button>
</form>