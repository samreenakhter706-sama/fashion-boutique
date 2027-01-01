<?php include 'db.php';
session_start();
if(isset($_POST['login'])){
$e=$_POST['email'];
$p=$_POST['password'];
$r=mysqli_query($conn,"SELECT * FROM users WHERE email='$e' AND password='$p'");
if(mysqli_num_rows($r)>0){ $_SESSION['user']=$e; echo 'Login Success'; }
else echo 'Invalid';
}
?>
<form method="post">
<input name="email">
<input name="password">
<button name="login">Login</button>
</form>