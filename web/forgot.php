<?php
$conn = new mysqli("localhost","root","","systum_clothing");

$message = "";

if(isset($_POST['send'])){

    $email = $_POST['email'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if($result->num_rows > 0){

        $otp = rand(100000,999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        $conn->query("UPDATE users SET otp='$otp', otp_expiry='$expiry' WHERE email='$email'");

        // 👉 For testing (later email send karisu)
        echo "<script>alert('Your OTP: $otp');</script>";

        header("refresh:1;url=verify_otp.php?email=$email");

    } else {
        $message = "Email not found ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<style>
body{background:#111;color:white;font-family:Arial}
.box{width:350px;margin:120px auto;background:#1a1a1a;padding:40px;text-align:center}
input{width:100%;padding:12px;margin:10px 0;background:#333;color:white;border:none}
button{padding:12px;width:100%;background:#ff3c00;color:white;border:none}
</style>
</head>

<body>

<div class="box">
<h2>Forgot Password</h2>

<form method="POST">
<input type="email" name="email" placeholder="Enter Email">
<button name="send">Send OTP</button>
</form>

<p><?php echo $message; ?></p>
</div>

</body>
</html>