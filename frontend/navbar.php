<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar">

    <!-- Logo -->
    <div class="logo">
        Fashion<span>Store</span>
    </div>

    <!-- Links -->
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="#bridal">Bridal</a></li>
        <li><a href="#mehndi">Mehndi</a></li>
          <li><a href="#formal">Formal</a></li>  
          <li><a href="#casual">Casual</a></li>
           <li><a href="#casual">Casual</a></li>
 <li><a href="#casual">moderen</a></li>





    </ul>

    <!-- Right Side -->
    <div class="nav-right">

        <input type="text" id="searchInput" placeholder="Search dresses...">

        <a href="cart.html" class="cart-btn">🛒 Cart</a>

        <!-- 🔥 LOGIN CHECK -->
        <?php if(isset($_SESSION['user'])) { ?>

            <div class="user-box">
                👤 <?php echo $_SESSION['user']['name']; ?>

                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

        <?php } else { ?>

            <a href="login.php" class="login-btn">Login</a>

        <?php } ?>

    </div>

</nav>

</body>
</html>