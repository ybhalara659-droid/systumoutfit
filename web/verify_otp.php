<?php
$conn = new mysqli("localhost","root","","systum_clothing");

$email = $_GET['email'];
$message = "";

if(isset($_POST['verify'])){

    $otp = $_POST['otp'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND otp='$otp'");

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(strtotime($user['otp_expiry']) > time()){
            header("Location: reset_password.php?email=$email");
        } else {
            $message = "OTP Expired ❌";
        }

    } else {
        $message = "Invalid OTP ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<style>
body{background:#111;color:white;font-family:Arial}
.box{width:350px;margin:120px auto;background:#1a1a1a;padding:40px;text-align:center}
input{width:100%;padding:12px;margin:10px 0;background:#333;color:white;border:none}
button{padding:12px;width:100%;background:#ff3c00;color:white;border:none}
</style>
</head>

<body>

<div class="box">
<h2>Enter OTP</h2>

<form method="POST">
<input type="text" name="otp" placeholder="Enter OTP">
<button name="verify">Verify</button>
</form>

<p><?php echo $message; ?></p>
</div>

</body>
</html>