<?php
session_start();

// PROTECT PAGE
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// DATABASE CONNECTION
$conn = new mysqli("localhost","root","","systum_clothing");

if($conn->connect_error){
    die("Connection Failed: ".$conn->connect_error);
}

// GET USER DATA
$name = $_SESSION['user'];

$result = $conn->query("SELECT * FROM users WHERE name='$name'");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile - Systum Clothing</title>

<style>

body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#0f0f0f;
    color:white;
}

/* NAVBAR */
header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 50px;
    background:black;
}

header h1{
    color:#ff4d00;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;
    font-weight:bold;
}

nav a:hover{
    color:#ff4d00;
} 

/* PROFILE SECTION */
.profile-container{
    display:flex;
    justify-content:center;
    align-items:center;
    padding:60px 20px;
}

.profile-card{
    width:400px;
    background:#1a1a1a;
    border-radius:15px;
    padding:30px;
    text-align:center;
    box-shadow:0 0 25px rgba(255,77,0,0.3);
    border:1px solid rgba(255,77,0,0.2);
}

.profile-card:hover{
    box-shadow:0 0 40px rgba(255,77,0,0.6);
}

/* Profile Image */
.profile-img{
    width:120px;
    height:120px;
    border-radius:50%;
    border:3px solid #ff4d00;
    object-fit:cover;
    margin-bottom:20px;
}

/* User Info */
.profile-card h2{
    margin:10px 0 5px;
}

.profile-card p{
    color:#aaa;
    margin:5px 0;
}

/* Buttons */
.btn{
    display:inline-block;
    margin-top:15px;
    padding:12px 25px;
    background:#ff4d00;
    color:white;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

.btn:hover{
    background:#ff2a00;
    box-shadow:0 0 15px #ff4d00;
}

.logout{
    background:#222;
    border:1px solid #ff4d00;
}

.logout:hover{
    background:#ff4d00;
}

</style>
</head>

<body>

<header>
    <h1>Systum Clothing</h1>
    <nav>
        <a href="home.php">Home</a>
        <a href="products.php">Products</a>
        <a href="product.php">Checkout</a>
        <a href="cart.php">Cart</a>
        <a href="profile.php" class="active">Profile</a>
    </nav>
</header>

<section class="profile-container">

    <div class="profile-card">
        <img src="./i/9.png" class="profile-img">

        <!-- ✅ USER DATA FROM DATABASE -->
        <h2><?php echo $user['name']; ?></h2>
        <p>Email: <?php echo $user['email']; ?></p>
        <p>Phone: <?php echo $user['phone']; ?></p>
        <p>Member Since: <?php echo date("M Y"); ?></p>

        <!-- LOGOUT BUTTON -->
        <a href="logout.php">
            <button class="btn logout">Logout</button>
        </a>
    </div>

</section>

</body>
</html>