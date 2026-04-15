<?php
$conn = mysqli_connect("localhost","root","","systum_clothing");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$query = "SELECT * FROM products";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Systum Clothing - Store</title>

<style>

/* ===== GLOBAL ===== */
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
box-shadow:0 4px 15px rgba(0,0,0,0.6);
}

.nav-links a:hover,
.nav-links li a.active{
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

/* ===== PRODUCTS GRID ===== */

.products{
padding:80px 60px;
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
margin:10px 0;
font-weight:500;
}

/* ===== PRICE STYLE ===== */

.price span{
text-decoration:line-through;
color:#888;
margin-right:8px;
}

.price small{
color:#ff3c00;
font-size:20px;
font-weight:bold;
}

/* ===== BUTTONS ===== */

.product button{
margin-top:8px;
width:100%;
padding:10px;
border:none;
border-radius:6px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

.product button:first-of-type{
background:#222;
color:white;
border:1px solid #ff3c00;
}

.product button:first-of-type:hover{
background:#ff3c00;
box-shadow:0 0 15px rgba(255,60,0,0.6);
}

.product button:last-of-type{
background:#ff3c00;
color:white;
box-shadow:0 0 10px rgba(255,60,0,0.5);
}

.product button:last-of-type:hover{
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
<a href="home.php">Home</a>
<a href="products.php" class="active">Products</a>
<a href="product.php">Checkout</a>
<a href="cart.php">Cart</a>
<a href="profile.php">Profile</a>
</nav>
</header>

<div class="products">

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<div class="product">

<img src="./i/<?php echo $row['image']; ?>">

<p><?php echo $row['name']; ?></p>

<p class="price">
<span>₹<?php echo $row['old_price']; ?></span>
<small>₹<?php echo $row['price']; ?></small>
</p>

<button onclick="addToCart('<?php echo $row['name']; ?>',<?php echo $row['price']; ?>,'./i/<?php echo $row['image']; ?>')">
Add to Cart
</button>

<button onclick="buyNow('<?php echo $row['name']; ?>',<?php echo $row['price']; ?>,'./i/<?php echo $row['image']; ?>')">
Buy Now
</button>

</div>

<?php } ?>

</div>

<footer>
<p>© 2026 Systum Clothing. All Rights Reserved.</p>
</footer>

<script>

function addToCart(name, price, image) {

let cart = JSON.parse(localStorage.getItem("cart")) || [];
let existing = cart.find(item => item.name === name);

if(existing){
existing.quantity += 1;
}else{
cart.push({ name, price, image, quantity:1 });
}

localStorage.setItem("cart", JSON.stringify(cart));

alert("Product Added To Cart 🛒");

window.location.href = "cart.php";

}

function buyNow(name, price, image){

let product = { name, price, image, quantity:1 };

localStorage.setItem("buyNow", JSON.stringify(product));

window.location.href = "product.php";

}

</script>

</body>
</html>