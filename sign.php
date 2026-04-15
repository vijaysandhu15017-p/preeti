<?php 
	include 'connection.php';
	if(isset($_POST['signup'])){
		$phonenumber=$_POST['phonenumber'];
		$name=$_POST['name'];
		$password=$_POST['password'];
		$address=$_POST['address'];
		if(!empty($phonenumber)&& !empty($password)&& !empty($address))
		{
			$query="INSERT INTO `sign`(`phonenumber`, `name`, `password`, `address`) VALUES ('$phonenumber','$name','$password','$address')";
			$is_insert=mysqli_query($conn,$query);
			if($is_insert){ 
				echo"<script>alert('Signup success')</script>";
				echo"<script>window.open('../preeti2/login.php','_self')</script>";
				exit();
			}
			else
			{
				echo "Query failed: ".mysqli_error($conn);
			}
		}
		else{
			echo"<script>alert('please enter information')</script>";
		}
	}

?>

<html>
	<head>
		<link rel="stylesheet" href="index.css">
		<title>jewellwry</title>
	</head>	
	<body bgcolor="black" text="white">
		<div class="sty">
			<a style="height:15px;width:70px;border:1px solid white;margin-top:-20px;background-color:#3d464d;"href="login.php">Login</a>
			<a style="height:15px;width:70px;border:1px solid white;margin-top:-20px;background-color:#3d464d;margin-left:10px;"href="sign.php">Sign Up</a>
		</div>
		<nav>
			<img src="loa1.png" style="height:60px;width:80px;margin-right:720px;margin-top:5px;">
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
		<form method="POST">
			<div style="width:30%;margin-top:50px;height:380px;padding-left:50px;border:1px solid white;margin-left:10px;">
				<h1 style="margin-left:120px;margin-top:10px;">Sign Up</h1>
				<input type="number" name="phonenumber"placeholder="phone number"style="width:320px;padding:10px;margin-top:20px;"><br><br>
				<input type="text" name="name" size="40" placeholder="Enter your name"style="padding:10px;margin-top:-5px;"><br><br>
				<input type="password" name="password" size="40" placeholder="password"style="padding:10px;margin-top:-5px;"><br><br>
				<input type="text" name="address" size="40" placeholder="Enter your address"style="padding:10px;margin-top:-5px;"><br><br>
				<input type="submit" name="signup" value="sign up"style="width:80px;height:40px;margin-left:120px;">
			</div>
		</form>
		<img src="sig.jfif"style="height:480px;width:560px;margin-left:780px;margin-top:-425px;">
	</body>
</html>
		