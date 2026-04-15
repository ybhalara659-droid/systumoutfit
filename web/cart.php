<!DOCTYPE html>
<html>
<head>
  <title>Systum Clothing - Cart</title>

  <style>
    body{
      margin:0;
      font-family:'Segoe UI', Arial, sans-serif;
      background:linear-gradient(135deg,#0f0f0f,#1a1a1a,#111);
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
      box-shadow:0 4px 15px rgba(0,0,0,0.7);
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

    /* ===== MAIN ===== */
    main{
      padding:60px;
    }

    h2{
      text-align:center;
      margin-bottom:40px;
      font-size:30px;
      color:#ff3c00;
      letter-spacing:1px;
    }

    /* ===== TABLE ===== */
    table{
      width:100%;
      border-collapse:collapse;
      background:rgba(26,26,26,0.95);
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 10px 30px rgba(0,0,0,0.6);
      border:1px solid rgba(255,60,0,0.2);
    }

    thead{
      background:#000;
    }

    th{
      padding:18px;
      color:#ff3c00;
      font-size:16px;
    }

    td{
      padding:18px;
      text-align:center;
      border-bottom:1px solid #222;
    }

    tr:hover{
      background:#202020;
    }

    td img{
      border-radius:8px;
      margin-right:10px;
      vertical-align:middle;
      box-shadow:0 5px 15px rgba(0,0,0,0.6);
    }

    /* ===== REMOVE BUTTON ===== */
    td button{
      background:#222;
      color:white;
      padding:8px 15px;
      border:none;
      border-radius:6px;
      cursor:pointer;
      transition:0.3s;
    }

    td button:hover{
      background:#ff3c00;
      transform:scale(1.05);
    }

    /* ===== CART SUMMARY ===== */
    .cart-summary{
      text-align:center;
      margin-top:50px;
    }

    .cart-summary h3{
      font-size:26px;
      color:#ff3c00;
      margin-bottom:25px;
    }

    .cart-summary button{
      background:#ff3c00;
      color:white;
      padding:14px 30px;
      border:none;
      border-radius:8px;
      cursor:pointer;
      font-weight:bold;
      font-size:16px;
      transition:0.3s;
      box-shadow:0 0 15px rgba(255,60,0,0.6);
    }

    .cart-summary button:hover{
      background:#ff1e00;
      transform:scale(1.07);
      box-shadow:0 0 25px rgba(255,60,0,0.9);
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
    <a href="home.php">Home</a>
    <a href="products.php">products</a>
    <a href="product.php">Checkout</a>
    <a href="cart.php" class="active">Cart</a>
    <a href="profile.php">Profile</a>
  </nav>
</header>

<main>
  <h2>🛒 Your Cart</h2>

  <table id="cartTable">
    <thead>
      <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Remove</th>
      </tr>
    </thead>
    <tbody id="cartBody"></tbody>
  </table>

  <div class="cart-summary">
    <h3 id="totalPrice">Total: ₹0</h3>
    <button onclick="goCheckout()">Proceed To Checkout</button>
  </div>
</main>



<script>
window.onload = function() {

  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let cartBody = document.getElementById("cartBody");
  let total = 0;

  if(cart.length === 0){
    cartBody.innerHTML = `
      <tr>
        <td colspan="5">
          Your cart is empty 🛒
        </td>
      </tr>
    `;
    return;
  }

  cart.forEach((item, index) => {

    let subtotal = item.price * item.quantity;
    total += subtotal;

    cartBody.innerHTML += `
      <tr>
        <td>
          <img src="${item.image}" height="60">
          ${item.name}
        </td>
        <td>$${item.price}</td>
        <td>${item.quantity}</td>
        <td>$${subtotal}</td>
        <td>
          <button onclick="removeItem(${index})">Remove</button>
        </td>
      </tr>
    `;
  });

  document.getElementById("totalPrice").innerText =
    "Total: $" + total;
};

function removeItem(index){
  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  cart.splice(index, 1);
  localStorage.setItem("cart", JSON.stringify(cart));
  location.reload();
}

function goCheckout(){
  window.location.href = "product.php";
}
</script>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<footer>
  <!-- <nav>
    <a href="home.php">Home</a>
    <a href="products.php">products</a>
    <a href="product.php">Checkout</a>
    <a href="cart.php" class="active">Cart</a>
  </nav> -->
  <p>© 2026 Systum Clothing. All Rights Reserved.</p>
</footer>
</body>
</html>