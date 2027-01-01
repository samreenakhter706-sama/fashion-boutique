<?php
session_start();

$conn = new mysqli("localhost", "root", "", "fashion");

?>

<h1>Your Cart</h1>

<?php

$total = 0;

if(isset($_SESSION['cart'])){

foreach($_SESSION['cart'] as $id){

$result = $conn->query("SELECT * FROM products WHERE id=$id");

$product = $result->fetch_assoc();

$total += $product['price'];

?>

<div>

<h3><?php echo $product['name']; ?></h3>

<p>Rs. <?php echo $product['price']; ?></p>

<img src="images/<?php echo $product['image']; ?>" width="150">

</div>

<?php
}
}
?>

<h2>Total: Rs. <?php echo $total; ?></h2>