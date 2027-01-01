<?php include 'db.php';
if(isset($_POST['register'])){
$n=$_POST['name'];
$e=$_POST['email'];
$p=$_POST['password'];
mysqli_query($conn,"INSERT INTO users(name,email,password) VALUES('$n','$e','$p')");
echo 'Registered';
}
?>
<form method="post">
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input name="password" placeholder="Password">
<button name="register">Register</button>
</form>