<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Collection</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:0;
        }

        .heading{
            text-align:center;
            background:#222;
            color:white;
            padding:20px;
        }

        .container{
            display:flex;
            justify-content:center;
            margin-top:50px;
        }

        .card{
            width:320px;
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 4px 10px rgba(0,0,0,0.2);
            text-align:center;
        }

        .card img{
            width:100%;
            height:350px;
            object-fit:cover;
        }

        .card h2{
            margin:15px 0 10px;
        }

        .price{
            color:#e91e63;
            font-size:20px;
            font-weight:bold;
        }

        .category{
            color:gray;
            margin-bottom:10px;
        }

        .btn{
            display:inline-block;
            background:#e91e63;
            color:white;
            text-decoration:none;
            padding:10px 20px;
            border-radius:5px;
            margin-bottom:20px;
        }

        .btn:hover{
            background:#c2185b;
        }
    </style>
</head>
<body>

<?php
$dress = [
    "name" => "Modern Fusion Dress",
    "category" => "Modern",
    "price" => "Rs. 6,500",
    "image" => "images/summer.jpg"
];
?>

<div class="heading">
    <h1>Modern Collection</h1>
</div>

<div class="container">
    <div class="card">
        <img src="<?php echo $dress['image']; ?>" alt="Modern Dress">

        <h2><?php echo $dress['name']; ?></h2>

        <p class="category">
            Category: <?php echo $dress['category']; ?>
        </p>

        <p class="price">
            <?php echo $dress['price']; ?>
        </p>

        <a href="#" class="btn">Add to Cart</a>
    </div>
</div>

</body>
</html>