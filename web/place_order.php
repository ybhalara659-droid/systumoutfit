<?php

include("connection.php");

$name = $_POST['name'];
$address = $_POST['address'];
$phone = $_POST['phone'];
$product = $_POST['product'];

$sql = "INSERT INTO orders (name,address,phone,product)
VALUES ('$name','$address','$phone','$product')";

if(mysqli_query($conn,$sql)){
    echo "success";
}else{
    echo "error";
}

?>