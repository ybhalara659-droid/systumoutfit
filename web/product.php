<!DOCTYPE html>
<html>
<head>
  <title>Systum Clothing - Checkout</title>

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

    .active{
      color:#ff3c00;
    }

    .navbar ul li a:hover,
    .navbar ul li a.active{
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

    /* ===== MAIN LAYOUT ===== */
    main{
      display:flex;
      gap:50px;
      padding:60px;
      flex-wrap:wrap;
      justify-content:center;
    }

    .box{
      background:rgba(26,26,26,0.95);
      padding:35px;
      border-radius:12px;
      width:450px;
      max-width:100%;
      box-shadow:0 10px 30px rgba(0,0,0,0.6);
      border:1px solid rgba(255,60,0,0.2);
    }

    h2{
      margin-bottom:25px;
      color:#ff3c00;
      letter-spacing:1px;
    }

    /* ===== INPUTS ===== */
    input{
      width:100%;
      padding:12px;
      border:none;
      border-radius:6px;
      margin-bottom:8px;
      background:#222;
      color:white;
      font-size:14px;
      transition:0.3s;
    }

    input:focus{
      outline:none;
      border:1px solid #ff3c00;
      box-shadow:0 0 10px rgba(255,60,0,0.4);
    }

    small{
      color:#ff4d4d;
      font-size:12px;
      display:block;
      margin-bottom:8px;
    }

    /* ===== ORDER ITEMS ===== */
    #checkoutItems div{
      border-bottom:1px solid #333;
      padding:15px 0;
    }

    #checkoutItems img{
      border-radius:8px;
      margin-bottom:5px;
      box-shadow:0 5px 15px rgba(0,0,0,0.5);
    }

    h3{
      margin-top:15px;
    }

    #finalTotal{
      color:#ff3c00;
      font-size:24px;
    }

    /* ===== BUTTON ===== */
    button{
      margin-top:25px;
      padding:14px;
      width:100%;
      border:none;
      border-radius:8px;
      font-weight:bold;
      cursor:pointer;
      background:#ff3c00;
      color:white;
      font-size:15px;
      transition:0.3s;
      box-shadow:0 0 15px rgba(255,60,0,0.6);
    }

    button:hover{
      background:#ff1e00;
      transform:scale(1.05);
      box-shadow:0 0 25px rgba(255,60,0,0.9);
    }

    button:disabled{
      background:gray;
      cursor:not-allowed;
      box-shadow:none;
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
    <a href="product.php" class="active">Checkout</a>
    <a href="cart.php">Cart</a>
    <a href="profile.php">Profile</a>
  </nav>
</header>

<main>

  <!-- Billing -->
  <div class="box">
    <h2>Billing Details</h2>
    <form id="checkoutForm">

      <input type="text" id="firstName" placeholder="First Name">
      <small id="nameError"></small>

      <input type="text" id="address" placeholder="Address">
      <small id="addressError"></small>

      <input type="text" id="phone" placeholder="Phone Number">
      <small id="phoneError"></small>

    </form>
  </div>

  <!-- Order Summary -->
  <div class="box">
    <h2>Your Order</h2>
    <div id="checkoutItems"></div>

    <h3 id="subtotal">Subtotal: ₹0</h3>
    <h3>Shipping: ₹30</h3>
    <h2 id="finalTotal">Total: ₹0</h2>

    <button id="orderBtn" onclick="placeOrder()">Place Order</button>
  </div>

</main>
<br>
<br><br><br><br><br>
<footer>
  <!-- <nav>
    <a href="home.php">Home</a>
    <a href="products.php">products</a>
    <a href="product.php" class="active">Checkout</a>
    <a href="cart.php">Cart</a>
  </nav> -->
  <p>© 2026 Systum Clothing. All Rights Reserved.</p>
</footer>

<script>
let hasProduct = false;

window.onload = function(){

  let checkoutDiv = document.getElementById("checkoutItems");
  let subtotal = 0;

  let buyNow = JSON.parse(localStorage.getItem("buyNow"));

  if(buyNow){

    hasProduct = true;
    let itemTotal = buyNow.price * buyNow.quantity;
    subtotal = itemTotal;

    checkoutDiv.innerHTML = `
      <div>
        <img src="${buyNow.image}" height="60">
        <p><strong>${buyNow.name}</strong></p>
        <p>Qty: ${buyNow.quantity}</p>
        <p>$${itemTotal}</p>
      </div>
    `;

  } else {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    if(cart.length === 0){
      checkoutDiv.innerHTML = "<p>Your cart is empty.</p>";
      document.getElementById("orderBtn").disabled = true;
      return;
    }

    hasProduct = true;

    cart.forEach(item => {
      let itemTotal = item.price * item.quantity;
      subtotal += itemTotal;

      checkoutDiv.innerHTML += `
        <div>
          <img src="${item.image}" height="60">
          <p>${item.name}</p>
          <p>Qty: ${item.quantity}</p>
          <p>$${itemTotal}</p>
        </div>
      `;
    });
  }

  let shipping = 30;
  let finalTotal = subtotal + shipping;

  document.getElementById("subtotal").innerText =
    "Subtotal: $" + subtotal;

  document.getElementById("finalTotal").innerText =
    "Total: $" + finalTotal;
};

function validateForm(){

  let isValid = true;

  let name = document.getElementById("firstName").value.trim();
  let address = document.getElementById("address").value.trim();
  let phone = document.getElementById("phone").value.trim();

  document.getElementById("nameError").innerText = "";
  document.getElementById("addressError").innerText = "";
  document.getElementById("phoneError").innerText = "";

  if(name === ""){
    document.getElementById("nameError").innerText = "First name is required";
    isValid = false;
  }

  if(address === ""){
    document.getElementById("addressError").innerText = "Address is required";
    isValid = false;
  }

  if(phone === ""){
    document.getElementById("phoneError").innerText = "Phone number is required";
    isValid = false;
  } 
  else if(!/^[0-9]{10}$/.test(phone)){
    document.getElementById("phoneError").innerText = "Enter valid 10 digit phone number";
    isValid = false;
  }

  return isValid;
}

function placeOrder(){

  if(!hasProduct){
    alert("Your cart is empty!");
    return;
  }

  if(!validateForm()){
    return;
  }

  let name = document.getElementById("firstName").value;
  let address = document.getElementById("address").value;
  let phone = document.getElementById("phone").value;

  let cart = JSON.parse(localStorage.getItem("cart")) || [];
  let buyNow = JSON.parse(localStorage.getItem("buyNow"));

  let formData = new FormData();
  formData.append("name", name);
  formData.append("address", address);
  formData.append("phone", phone);

  if(buyNow){
    formData.append("product", buyNow.name);
    formData.append("price", buyNow.price);
    formData.append("quantity", buyNow.quantity);
  } else {
    formData.append("product", JSON.stringify(cart));
  }

  fetch("place_order.php",{
    method:"POST",
    body:formData
  })
  .then(res => res.text())
  .then(data => {

    if(data == "success"){
      alert("Order Placed Successfully 🎉");

      localStorage.removeItem("cart");
      localStorage.removeItem("buyNow");

      window.location.href="home.php";
    } else {
      alert("Order failed");
    }

  });

}</script>

</body>
</html>