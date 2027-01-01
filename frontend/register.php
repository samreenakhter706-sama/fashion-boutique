<?php
include '../backend/db.php';

$message = "";

if(isset($_POST['register']))
{
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Email already exists";
    }
    else
    {
        $query = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
        
        if(mysqli_query($conn, $query))
        {
            $message = "Registration Successful";
        }
        else
        {
            $message = "Registration Failed";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Fashion Boutique</title>

    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, sans-serif;
            background:linear-gradient(135deg,#ffe0e6,#f8f8f8);
        }

        .register-box{
            width:400px;
            background:white;
            padding:35px;
            margin:70px auto;
            border-radius:12px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#333;
            margin-bottom:25px;
        }

        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:15px;
        }

        button{
            width:100%;
            padding:12px;
            background:#e91e63;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#c2185b;
        }

        .msg{
            text-align:center;
            margin-bottom:10px;
            color:green;
        }

        .error{
            color:red;
        }

        .link{
            text-align:center;
            margin-top:15px;
        }

        .link a{
            text-decoration:none;
            color:#e91e63;
        }
    </style>
</head>

<body>

<div class="register-box">

    <h2>Create Account</h2>

    <?php if($message != "") { ?>
        <p class="msg"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">

        <input type="text" name="name" placeholder="Enter Full Name" required>

        <input type="email" name="email" placeholder="Enter Email" required>

        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="register">Register</button>

    </form>

    <div class="link">
        Already have account? <a href="login.php">Login</a>
    </div>

</div>

</body>
</html>