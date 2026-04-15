<?php
	include'connection.php';
	if(isset($_POST['add']))
	{
		$product_id=$_POST['product_id'];
		$quantiy=$_POST['quantiy'];

		$product_id=mysqli_real_escape_string($conn,$product_id);
		$quantiy=intval($quantiy);
		//fetch detalis from database
		$sql="SELECT * FROM products WHERE id='$product_id'";
		$result=$conn->query($sql);
		if($result->num_rows > 0)
		{
			$row=$result->fetch_assoc();
			$product_name=$row['name'];
			$price=$row['price'];
		}
		//create or update cart in session
		if(!isset($_SESSION['cart']))
		{
			$_SESSION['cart']=array();
			if(array_key_exists($product_id,$_SESSION['cart'])){
				//product already in cart,upadte quanity
				$_SESSION['cart'][$product_id]['quantiy']+=$quantiy;
			}
			else{
				//product not in cart,add it
				$_SESSION['cart'][$product_id]=array('name'=>$product_name,'price'=>$price,'quantiy'=>$quantiy);
			}
		}
		//remove item from cart
		if(isset($_GET['remove'])){
			$remove_id=$_GET['remove'];
			if(isset($_SESSION['cart'][$remove_id])){
				unset($_SESSION['cart']['$remove_id']);
				echo"<script>window.open('../preeti/cart.php','_self')</script>";
				exit();
			}
		}
		//disply cart contents
		if (basename($_SERVER)['php_SELF']=='cart.php')
			echo"<h1>Shopping Cart</h1>";
			if(isset($_SESSION['cart'])&& !empty($_SESSION['cart']))
			{
				echo"<table>";
				echo"<tr><th>Product</th><th>Price</th><th>Quantiy</th><th>Total</th><th>Action</th></tr>";

				$total_cart_price=0;
				foreach($_SESSION['cart'] as $id=>$item){
				$total_item_price=$item['price'] * $item['quantiy'];
				$total_cart_price+=$total_item_price;
				echo"
					<tr>
						<td>$product_name['name']</td>;
						<td>$price['price']</td>;
						<td>$quantiy['quantiy']</td>;
						<td>$total_item_price</td>;
						<td><a=href'addcart.php?remove=".id.remove"'>Remove</a></td>;
					</tr>;
				";

				echo"tr><td colspan='3'><strong>Total:</strong></td><td>"$total_cart_price"</td><td></td></tr>";
				echo"</table>";
				}
				else{
					echo"<p>Your cart is empty</p>"
				}
			}
		}
	}
	$conn->close();
?>
<html>
	<head>
		<link rel="stylesheet" href="index.css">
		<title>jewelery</title>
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
			<a>ADD TO CART</a>
			<a>ORDER</a>
		</nav>
	</body>
</html>