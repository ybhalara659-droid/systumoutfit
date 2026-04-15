<?php

$conn = mysqli_connect("localhost","root","","systum_clothing");

if(!$conn){
die("Connection Failed");
}

/* DELETE PRODUCT */

if(isset($_GET['delete'])){
$id = $_GET['delete'];
mysqli_query($conn,"DELETE FROM products WHERE id=$id");
header("Location:index.php");
}

/* ADD PRODUCT */

if(isset($_POST['add'])){

$name = $_POST['name'];
$price = $_POST['price'];
$old = $_POST['old_price'];

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../i/".$image);

$query = "INSERT INTO products(name,price,old_price,image)
VALUES('$name','$price','$old','$image')";

mysqli_query($conn,$query);

header("Location:index.php");

}

/* UPDATE PRODUCT */

if(isset($_POST['update'])){

$id = $_POST['id'];
$name = $_POST['name'];
$price = $_POST['price'];
$old = $_POST['old_price'];

if($_FILES['image']['name'] != ""){

$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../i/".$image);

mysqli_query($conn,"UPDATE products SET name='$name',price='$price',old_price='$old',image='$image' WHERE id=$id");

}else{

mysqli_query($conn,"UPDATE products SET name='$name',price='$price',old_price='$old' WHERE id=$id");

}

header("Location:index.php");

}

/* EDIT FETCH */

$edit = false;

if(isset($_GET['edit'])){
$edit = true;
$id = $_GET['edit'];
$editData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id=$id"));
}

$result = mysqli_query($conn,"SELECT * FROM products");

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Panel</title>

<style>

body{
margin:0;
font-family:'Segoe UI';
background:linear-gradient(135deg,#0f0f0f,#1a1a1a,#111);
color:white;
}

/* NAVBAR */

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 60px;
background:#000;
box-shadow:0 4px 15px rgba(0,0,0,0.6);
}

.logo{
font-size:24px;
font-weight:bold;
color:#ff3c00;
}

/* CONTAINER */

.container{
padding:60px;
text-align:center;
}

/* FORM BOX */

.box{
background:#1a1a1a;
padding:30px;
border-radius:10px;
width:400px;
box-shadow:0 5px 20px rgba(0,0,0,0.6);
margin:0 auto 50px auto;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:none;
border-radius:6px;
background:#222;
color:white;
}

button{
width:100%;
padding:12px;
border:none;
border-radius:6px;
background:#ff3c00;
color:white;
font-weight:bold;
cursor:pointer;
}

button:hover{
background:#ff1e00;
}

/* PRODUCT TABLE */

table{
width:80%;
margin:auto;
border-collapse:collapse;
margin-top:30px;
}

th,td{
padding:12px;
border-bottom:1px solid #333;
text-align:center;
}

img{
width:60px;
border-radius:6px;
}

.action-btn{
padding:6px 12px;
border:none;
border-radius:5px;
cursor:pointer;
margin:2px;
}

.edit{
background:#2196f3;
color:white;
}

.delete{
background:#ff3c00;
color:white;
}

h2{
color:#ff3c00;
}

</style>

</head>

<body>

<header>
<div class="logo">Admin Panel</div>
</header>

<div class="container">

<!-- ADD / EDIT PRODUCT -->

<div class="box">

<h2><?php echo $edit ? "Edit Product" : "Add Product"; ?></h2>

<form method="POST" enctype="multipart/form-data">

<?php if($edit){ ?>
<input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
<?php } ?>

<input type="text" name="name" placeholder="Product Name"
value="<?php echo $edit ? $editData['name'] : ''; ?>" required>

<input type="number" name="price" placeholder="Price"
value="<?php echo $edit ? $editData['price'] : ''; ?>" required>

<input type="number" name="old_price" placeholder="Old Price"
value="<?php echo $edit ? $editData['old_price'] : ''; ?>">

<input type="file" name="image">

<button name="<?php echo $edit ? 'update' : 'add'; ?>">
<?php echo $edit ? "Update Product" : "Add Product"; ?>
</button>

</form>

</div>

<!-- PRODUCT LIST -->

<h2>All Products</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Old Price</th>
<th>Image</th>
<th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td>₹<?php echo $row['old_price']; ?></td>

<td>
<img src="../i/<?php echo $row['image']; ?>">
</td>

<td>

<a href="index.php?edit=<?php echo $row['id']; ?>">
<button class="action-btn edit">Edit</button>
</a>

<a href="index.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">
<button class="action-btn delete">Delete</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>