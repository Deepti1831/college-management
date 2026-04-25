<?php
session_start();
include 'db.php';

$error = "";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($res && $res->num_rows > 0){
        $user = $res->fetch_assoc();

        if(password_verify($pass, $user['password'])){
            $_SESSION['user'] = $email;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Login</h2>

<!-- ERROR MESSAGE -->
<?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button name="login">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Signup</a></p>

</div>

</body>
</html>