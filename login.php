<?php
include 'db.php';
session_start();

$error = "";
$success = "";

/* LOGIN */
if(isset($_POST['login'])){
$email = $_POST['email'];
$pass = $_POST['password'];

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

/* FORGOT PASSWORD (SIMPLE RESET) */
if(isset($_POST['reset'])){
$email = $_POST['email'];
$newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

$res = $conn->query("SELECT * FROM users WHERE email='$email'");

if($res && $res->num_rows > 0){
$conn->query("UPDATE users SET password='$newpass' WHERE email='$email'");
$success = "Password updated successfully!";
} else {
$error = "Email not found!";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<style>
/* FORCE CENTER FIX (IMPORTANT) */
html, body{
    height:100%;
    margin:0;
}

.login-page{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(to right,#e2e2e2,#c9d6ff);
}

.login-box{
    width:340px;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    width:100%;
    padding:10px;
    background:#4f46e5;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.tab{
    text-align:center;
    margin-bottom:10px;
    font-weight:bold;
    color:#4f46e5;
}

.msg{
    text-align:center;
    color:red;
    margin-bottom:10px;
}

.success{
    text-align:center;
    color:green;
    margin-bottom:10px;
}

.small{
    text-align:center;
    font-size:12px;
    color:gray;
    cursor:pointer;
}
</style>

<body class="login-page">

<div class="login-box">

<div class="tab">College System Login</div>

<?php if($error!="") echo "<div class='msg'>$error</div>"; ?>
<?php if($success!="") echo "<div class='success'>$success</div>"; ?>

<!-- LOGIN FORM -->
<form method="POST">
    <input name="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>

<hr>

<!-- FORGOT PASSWORD -->
<div class="tab">Forgot Password</div>

<form method="POST">
    <input name="email" placeholder="Enter Email" required>
    <input name="new_password" type="password" placeholder="New Password" required>
    <button name="reset">Reset Password</button>
</form>

</div>

</body>
</html>