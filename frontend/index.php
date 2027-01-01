<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Fashion Boutique</title>
</head>
<body>
<?php include '../backend/db.php'; ?>
<?php include("navbar.php"); ?>
<?php include("hero.php"); ?>
<p><marquee>Latest Fashion for  Women </marquee></p>
<?php include("bridal.php"); ?>
<?php include("mehndi.php"); ?>
<?php include("formal.php"); ?>
<?php include("moderen.php");?>
<?php include("casual.php"); ?>
<?php include("sections.php"); ?>
<script>

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function() {

let filter = searchInput.value.toLowerCase();

let cards = document.querySelectorAll(".card");

cards.forEach(function(card){

let text = card.innerText.toLowerCase();

if(text.includes(filter)){
card.style.display = "block";
}
else{
card.style.display = "none";
}

});

});

</script>
</body>

</html>