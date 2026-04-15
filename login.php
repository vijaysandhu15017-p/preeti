<?php 
	include 'connection.php';
	session_start();
	//check when form is submitted
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
		$phonenumber=$_POST['phonenumber'];
		$password=$_POST['password'];

		$_SESSION['login_success']=true;

		$_SESSION['phonenumber']=$phonenumber;

		//query to find the name and password from database
		$sql="SELECT * FROM sign WHERE phonenumber=? AND password=?";
			
		$stmt=$conn->prepare($sql);
		$stmt->bind_param("ss",$phonenumber,$password);
		$stmt->execute();
		$result=$stmt->get_result();

		//checking name and password exist in database??
		if($result->num_rows > 0) { 
			echo"<script>alert('Success')</script>";
			echo"<script>window.open('../preeti2/index.php','_self')</script>";
			exit();	
		}
		else{
			echo"<script>alert('wrong phonenumber or password.Try again')</script>";
			echo"<script>window.open('../preeti2/login.php','_self')</script>";
			exit();
		}

		$stmt->close();
		$conn->close();
	}
?>

<html>
	<head>
		<link rel="stylesheet" href="index.css">
		<title>jewellery</title>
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
			<div style="width:30%;margin-top:100px;height:300px;padding-left:50px;border:1px solid white;margin-left:10px;">
				<h1 style="margin-left:120px;margin-top:10px;">Login</h1>
				<input type="number" name="phonenumber" size="40"placeholder="phonenumber"style="padding:10px;margin-top:20px;width:315px;"><br><br>
				<input type="password" name="password" size="40"placeholder="password"style="padding:10px;margin-top:10px;"><br><br>
				<input type="submit" name="login" value="login"style="width:80px;height:40px;margin-left:120px;">
			</div>
		</form>
		<img src="im23.jfif" style="height:400px;width:400px;margin-left:890px;margin-top:-355px;">
	</body>
</html>
		