<!DOCTYPE html>
<html>
<head>
  <title>Systum Clothing - Store</title>
<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
  <style>
    /* ===== GLOBAL ===== */
    body{
      margin:0;
      font-family: 'Segoe UI', Arial, sans-serif;
      background: linear-gradient(135deg,#0f0f0f,#1a1a1a,#111);
      color:white;
    }

    /* ===== NAVBAR ===== */
    header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      padding:18px 60px;
      background:#000;
      position:sticky;
      top:0;
      z-index:1000;
      box-shadow:0 4px 15px rgba(0,0,0,0.6);
    }

    .navbar ul li a:hover,
    .navbar ul li a.active{
        color:#ff3c00;
    }

    .active{
      color:#ff3c00;
    }

    .logo{
      font-size:24px;
      font-weight:bold;
      color:#ff3c00;
      letter-spacing:1px;
    }

    nav a{
      color:white;
      text-decoration:none;
      margin-left:30px;
      font-weight:500;
      transition:0.3s;
    }

    nav a:hover{
      color:#ff3c00;
    }

    /* ===== TOP IMAGE ===== */
    .top-banner img{
      width: 100%;
      height: 800px;
      display:block;
      border-bottom:2px solid rgba(255,60,0,0.3);
    }

    /* ===== PRODUCT SECTION ===== */
    .product-section{
      padding:80px 60px;
      text-align:center;
    }

    .product-section h2{
      font-size:32px;
      margin-bottom:60px;
      color:#ff3c00;
      letter-spacing:1px;
    }

    .products{
      display:flex;
      justify-content:center;
      gap:40px;
      flex-wrap:wrap;
    }

    .product{
      background:#1a1a1a;
      padding:20px;
      border-radius:12px;
      width:260px;
      transition:0.4s;
      box-shadow:0 5px 20px rgba(0,0,0,0.6);
      border:1px solid rgba(255,60,0,0.15);
    }

    .product:hover{
      transform:translateY(-12px);
      box-shadow:0 15px 30px rgba(255,60,0,0.4);
      border:1px solid rgba(255,60,0,0.4);
    }

    .product img{
      width:100%;
      border-radius:8px;
      margin-bottom:10px;
    }

    .product p{
      margin:12px 0;
      font-weight:500;
    }

    /* ===== BUTTON ===== */
    .product button{
      margin-top:10px;
      width:100%;
      padding:10px;
      border:none;
      border-radius:6px;
      cursor:pointer;
      font-weight:bold;
      background:#ff3c00;
      color:white;
      transition:0.3s;
      box-shadow:0 0 10px rgba(255,60,0,0.5);
    }

    .product button:hover{
      background:#ff1e00;
      transform:scale(1.05);
      box-shadow:0 0 20px rgba(255,60,0,0.8);
    }

    /* ===== FOOTER ===== */
    footer{
      background:#000;
      padding:35px;
      text-align:center;
      color:#aaa;
      margin-top:80px;
      border-top:1px solid rgba(255,60,0,0.2);
    }

  </style>
</head>

<body>

<header>
  <div class="logo">Systum Clothing</div>
  <nav>
    <a href="home.php" class="active">Home</a>
    <a href="products.php">Products</a>
    <a href="product.php">Checkout</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
  </nav>
</header>



<div class="top-banner">
  <img src="./i/6.jpg">
</div>

<section class="product-section">
  <h2>🔥 FEATURED PRODUCTS</h2>

  <div class="products">

    <div class="product">
      <img src="./i/hoodie1.jpg">
      <p>BADMOSS-HOODIE</p>
      <button onclick="EXPLORE()">EXPLORE</button>
    </div>

    <div class="product">
      <img src="./i/hoodie2.jpg">
      <p>CHOREHARYANA-AALE</p>
      <button onclick="EXPLORE()">EXPLORE</button>
    </div>

    <div class="product">
      <img src="./i/hoodie4.jpg">
      <p>DESI-SYSTUM-HOODIE</p>
      <button onclick="EXPLORE()">EXPLORE</button>
    </div>

    <div class="product">
      <img src="./i/hoodie3.jpg">
      <p>SYSTUMM-HOODIE</p>
      <button onclick="EXPLORE()">EXPLORE</button>
    </div>

    <div class="product">
      <img src="./i/hoodie5.jpg">
      <p>SANATANI-HOODIE</p>
      <button onclick="EXPLORE()">EXPLORE</button>
    </div>

  </div>
</section>

<footer>
  <!-- <nav>
    <a href="home.php" class="active">Home</a>
    <a href="products.php">Products</a>
    <a href="product.php">Checkout</a>
    <a href="cart.php">Cart</a>
  </nav> -->
  <p>© 2026 Systum Clothing. All Rights Reserved.</p>
</footer>

<script>
function EXPLORE(){
  window.location.href = "products.php";
}
</script>

</body>
</html>