<?php
$conn = new mysqli("localhost","root","","systum_clothing");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

$message = "";

if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);

    if($name=="" || $email=="" || $password=="" || $phone==""){
        $message = "All fields required!";
    } else {

        $check = $conn->query("SELECT * FROM users WHERE email='$email'");

        if($check->num_rows > 0){
            $message = "Email already registered!";
        } else {

            // 🔥 HASH PASSWORD
            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(name,email,password,phone)
                    VALUES('$name','$email','$hashed','$phone')";

            if($conn->query($sql)){
                echo "<script>alert('Registration Successful');</script>";
                header("refresh:1,url=login.php");
                exit();
            } else {
                $message = "Error: ".$conn->error;
            }
        }
    }
}
?><!DOCTYPE html>
<html>
<head>
    <title>Registration - Systum Clothing</title>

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
        font-weight:500;
        transition:0.3s;
    }

    .navbar ul li a:hover,
    .navbar ul li a.active{
        color:#ff3c00;
    }

    .form-container{
        width:380px;
        margin:100px auto;
        background:#1a1a1a;
        padding:40px;
        border-radius:8px;
        text-align:center;
        box-shadow:0 10px 25px rgba(0,0,0,0.6);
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
        outline:none;
    }

    .form-container input:focus{
        border:1px solid #ff3c00;
    }

    .form-container button{
        width:100%;
        padding:12px;
        margin-top:20px;
        border:none;
        border-radius:5px;
        background:#ff3c00;
        color:white;
        font-weight:bold;
        cursor:pointer;
        transition:0.3s;
    }

    .form-container button:hover{
        background:#ff1e00;
        transform:scale(1.05);
    }

    .msg{
        color:#00ffcc;
        margin-top:10px;
    }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <div class="logo">Systum Clothing</div>

        <ul>
            <li><a href="login.php">Login</a></li>
            <li><a href="registration.php" class="active">Register</a></li>
        </ul>
    </nav>
</header>

<div class="form-container">
    <h1>Registration Form</h1>

    <form method="POST">

        <input type="text" name="name" placeholder="First Name">

        <input type="email" name="email" placeholder="Email">

        <input type="password" name="password" placeholder="Password">

        <input type="text" name="phone" placeholder="Phone Number">

        <button name="register">Register</button>

    </form>

    <p class="msg"><?php echo $message; ?></p>

</div>

</body>
</html>