<!DOCTYPE html>
<html>
<head>
  <title>Systum Clothing - Official Store</title>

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
      color:#ff3c00;
      font-size:24px;
      font-weight:bold;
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

    /* ===== HERO SECTION ===== */
    .hero{
      height:90vh;
      display:flex;
      flex-direction:column;
      justify-content:center;
      align-items:center;
      text-align:center;
      background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8));
    }

    .hero h1{
      font-size:52px;
      margin-bottom:15px;
      color:#ff3c00;
    }

    .hero p{
      font-size:18px;
      color:#ccc;
      margin-bottom:25px;
    }

    .btn{
      padding:14px 30px;
      background:#ff3c00;
      color:white;
      text-decoration:none;
      font-weight:bold;
      border-radius:6px;
      transition:0.3s;
      box-shadow:0 0 15px rgba(255,60,0,0.5);
    }

    .btn:hover{
      background:#ff1e00;
      transform:scale(1.08);
      box-shadow:0 0 25px rgba(255,60,0,0.8);
    }

    /* ===== SECTION ===== */
    .section{
      padding:80px 60px;
      text-align:center;
    }

    .section h2{
      font-size:32px;
      margin-bottom:50px;
      color:#ff3c00;
    }

    /* ===== PRODUCT CARDS ===== */
    .products{
      display:flex;
      justify-content:center;
      gap:35px;
      flex-wrap:wrap;
    }

    .card{
      background:#1a1a1a;
      padding:20px;
      border-radius:12px;
      width:260px;
      transition:0.4s;
      box-shadow:0 5px 20px rgba(0,0,0,0.6);
      border:1px solid rgba(255,60,0,0.2);
    }

    .card:hover{
      transform:translateY(-12px);
      box-shadow:0 15px 30px rgba(255,60,0,0.4);
    }

    .card img{
      width:100%;
      border-radius:8px;
    }

    .card h3{
      margin:15px 0 5px;
    }

    /* ===== FOOTER ===== */
    footer{
      background:#000;
      padding:35px;
      text-align:center;
      color:#aaa;
      margin-top:60px;
      border-top:1px solid rgba(255,60,0,0.2);
    }

  </style>
</head>

<body>

<header>
  <div class="logo">Systum Clothing</div>
  <nav>
    <a href="index.php" class="active">Index</a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <h1>Explore Our Products</h1>
  <p>Premium Streetwear Collection | Limited Edition Drops</p>
  <a href="registration.php" class="btn">Shop Now</a>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
  <h2>Featured Collection</h2>

  <div class="products">

    <div class="card">
      <img src="i/hoodie2.jpg">
      <h3>CHOREHARYANA-AALE</h3>
    </div>

    <div class="card">
      <img src="i/hoodie1.jpg">
      <h3>BADMOSS-HOODIE</h3>
    </div>

    <div class="card">
      <img src="i/hoodie3.jpg">
      <h3>SYSTUMM-HOODIE</h3>
    </div>

  </div>
</section>

<footer>
  <p>© 2026 Systum Clothing. All Rights Reserved.</p>
</footer>

</body>
</html>