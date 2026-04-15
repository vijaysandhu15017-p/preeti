<?php
	include 'connection.php';
	session_start();

	if(!isset($_SESSION['login_success']) || $_SESSION['login_success'] !== true) {
		echo"<script>window.open('login.php','_self')</script>";
		exit();
	}

	$phonenumber=$_SESSION['phonenumber'];

	$user_query=mysqli_query($conn, "SELECT * FROM sign WHERE phonenumber='$phonenumber'");
	$user_result=mysqli_fetch_assoc($user_query);

	if(isset($_POST['add_to_cart'])) {
		$item_name = $_POST['item_name'];
		$item_price = $_POST['item_price'];

		$sql = "INSERT INTO `add`(`phonenumber`, `item_name`, `item_price`) VALUES ('$phonenumber','$item_name','$item_price')";
		$result=mysqli_query($conn,$sql);

		if($result) {
			echo"<script>alert('Add To Cart')</script>";
			echo"<script>window.open('login.php','_self')</script>";
			exit();
		} else {
			echo"Error: ". $sql . "<br>" . $conn->error;

		}
	}
	$conn->close();		
?>

<html>
	<head>
		<link rel="stylesheet" href="index.css">
		<title>KHANA KHAZANA</title>
	</head>	
	<body bgcolor="black" text="white">
		<div class="sty">
			<a style="height:15px;width:70px;border:1px solid white;margin-top:-20px;background-color:#3d464d;"href="login.php">Login</a>
			<a style="height:15px;width:70px;border:1px solid white;margin-top:-20px;background-color:#3d464d;margin-left:10px;"href="sign.php">Sign Up</a>
		</div>		
		<nav>
		<img src="loa1.png"style="height:60px;width:80px;margin-right:720px;margin-top:5px;">
			<a href="index.php">HOME</a>
			<div class="dropdown">
				<a class="dropbtn">CATEGORIES</a>
				<div class="dropdown-content">
					<a href="gold.php">GOLD</a>
					<a href="diamond.php">DIAMOND</a>
					<a href="silver.php">SILVER</a>
				</div>
			</div>
			<a href="add2.php">ADD TO CART</a>
			<a>ORDER</a>
		</nav>
		<div class="first_row">
			<div>
				<img class="circular_image" src="goldr3.jfif" style="height:300px;width:400px;margin-left:10px;margin-top:40px;">
				<h2 style="margin-top:10px;margin-left:10px;">Gold Ring </h2>
				<h2 style="margin-left:10px;">Qty:1</h2>
				<h2 style="margin-top:10px;margin-left:10px;">Rs. 70,000.00</h2>
				<form  method="POST">	
					<input type="hidden" name="item_name" value="Gold Ring">
					<input type="hidden" name="item_price" value="70000">
					<input type="submit"value="Order Now"style="height:34px;width:80px;margin-left:10px;margin-top:10px;">
					<input type="submit" value="add to cart" name="add_to_cart"style="height:34px;width:80px;margin-left:5px;margin-top:10px;">
				</form>
			</div>
			<div>
				<img class="circular_image" src="golds.jfif" style="height:300px;width:400px;margin-left:475px;margin-top:-300px;">
				<h2 style="margin-top:-30px;margin-left:475px;">Gold Necklace </h2>
				<h2 style="margin-top:-30px;margin-left:475px;">Qty:1</h2>
				<h2 style="margin-top:-30px;margin-left:475px;">Rs. 90,000.00</h2>
				<form  action="add2.php" method="POST">
					<input type="submit"value="Order Now"style="height:34px;width:80px;margin-left:320px;margin-top:-80px;">
					<input type="submit"value="Add to Cart"name="add"style="height:34px;width:80px;margin-left:405px;margin-top:-80px;">
				</form>
			</div>
			<div>
				<img class="circular_image" src="goldb.jfif" style="height:300px;width:400px;margin-left:935px;margin-top:-450px;">
				<h2 style="margin-top:10px;margin-left:955px;"> Gold Bangles</h2>
				<h2 style="margin-top:1px;margin-left:955px;">Qty:1 </h2>
				<h2 style="margin-top:5px;margin-left:955px;">Rs. 1,30.000.00</h2>
				<form  method="POST">
					<input type="submit"value="Order Now"style="height:35px;width:80px;margin-left:1130px;margin-top:80px;">
					<input type="submit"value="Add to Cart"name="add"style="height:35px;width:80px;margin-left:5px;margin-top:-160px;">
					
		
				</form>
			</div>
		</div>
	</body>
</html>
