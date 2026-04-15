<?php
$conn = new mysqli("localhost","root","","systum_clothing");

$email = $_GET['email'];
$message = "";

if(isset($_POST['reset'])){

    $pass = $_POST['password'];
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $conn->query("UPDATE users SET password='$hash', otp=NULL, otp_expiry=NULL WHERE email='$email'");

    echo "<script>alert('Password Reset Successful');</script>";
    header("refresh:1;url=login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body{background:#111;color:white;font-family:Arial}
.box{width:350px;margin:120px auto;background:#1a1a1a;padding:40px;text-align:center}
input{width:100%;padding:12px;margin:10px 0;background:#333;color:white;border:none}
button{padding:12px;width:100%;background:#ff3c00;color:white;border:none}
</style>
</head>

<body>

<div class="box">
<h2>New Password</h2>

<form method="POST">
<input type="password" name="password" placeholder="Enter New Password">
<button name="reset">Reset Password</button>
</form>

<p><?php echo $message; ?></p>
</div>

</body>
</html>