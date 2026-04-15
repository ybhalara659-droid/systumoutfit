<?php
session_start();

$conn = new mysqli("localhost","root","","systum_clothing");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

$message = "";

if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if($email=="" || $password==""){
        $message = "Enter Email & Password";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){

            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){

                $_SESSION['user'] = $user['name'];

                header("Location: home.php");
                exit();

            } else {
                $message = "Wrong Password ❌";
            }

        } else {
            $message = "Email not found ❌";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - Systum Clothing</title>

<style>
body{
margin:0;
font-family: Arial, sans-serif;
background:#111;
color:white;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:15px 40px;
background:#000;
}

.active{
color:#ff3c00;
}

.logo{
font-size:22px;
font-weight:bold;
color:#ff3c00;
}

.navbar ul{
list-style:none;
display:flex;
gap:20px;
margin:0;
padding:0;
}

.navbar ul li a{
color:white;
text-decoration:none;
}

.navbar ul li a:hover,
.navbar ul li a.active{
color:#ff3c00;
}

.form-container{
width:350px;
margin:120px auto;
background:#1a1a1a;
padding:40px;
border-radius:8px;
text-align:center;
}

.form-container h1{
margin-bottom:25px;
color:#ff3c00;
}

.form-container input{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:5px;
background:#333;
color:white;
}

.form-container button{
width:100%;
padding:12px;
margin-top:20px;
background:#ff3c00;
color:white;
border:none;
cursor:pointer;
}

.form-container button:hover{
background:#ff1e00;
}

.error{
color:#ff4d4d;
}
</style>
</head>

<body>

<header>
<nav class="navbar">
<div class="logo">Systum Clothing</div>
<ul>
<li><a href="login.php" class="active">Login</a></li>
<li><a href="registration.php">Register</a></li>
</ul>
</nav>
</header>

<div class="form-container">
<h1>Login</h1>

<form method="POST">

<input type="email" name="email" placeholder="Email">
<small class="error"></small>

<input type="password" name="password" placeholder="Password">
<small class="error"></small>

<!-- 🔥 FORGOT PASSWORD BUTTON -->
<div style="text-align:right; margin-top:-5px;">
<a href="forgot.php" style="color:#ff3c00; font-size:13px; text-decoration:none;"
onmouseover="this.style.textDecoration='underline'"
onmouseout="this.style.textDecoration='none'">
Forgot Password?
</a>
</div>

<button name="login">Login</button>

</form>

<p style="color:#00ffcc;"><?php echo $message; ?></p>
</div>

</body>
</html>