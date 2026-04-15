<?php
    session_set_cookie_params(3600);
    include 'connection.php';

    //enable error reporting for debugging
    error_reporting(E_ALL);
    ini_set('display_errors',1);

    session_start();

    if(!isset($_SESSION['login_success']) || $_SESSION['login_success'] !== true)
    {
        echo"<script>window.open('login.php','_self')</script>";
        exit();
    }
    $phonenumber= $_SESSION['phonenumber'];

    $user_query=mysqli_query($conn, "SELECT * FROM  sign WHERE phonenumber='$phonenumber'");
    $user_result=mysqli_fetch_assoc($user_query);

    //check for errors in the sign query
    if(!$user_query) {
        echo "Error in sign query: " . mysqli_error($conn);
    }
    //debugging: output the phone number being used in the query
    //echo "phone number used for add query: " . $number; 
?>
<html>
<head>
     <title>order</title>
</head>
<body bgcolor="black" text="white">
    <table border="1">
        <thread>
            <tr>
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>
        </thread>
        <?php
            $query = mysqli_query($conn, "SELECT * FROM `add` WHERE phonenumber = '$phonenumber'");

            // Check for errors in the orders query
            if (!$query) {
                echo "Error in orders query: " . mysqli_error($conn);
            }

            $query_row = mysqli_num_rows($query);
            if($query_row != 0)
            {
                while($result = mysqli_fetch_assoc($query)) // Removed the extra semicolon here
                {
                    echo
                    "
                        <tr>
                            <td>".$result['item_name']."</td>
                            <td>".$result['item_price']."</td>
                    ";
                }
            }
            else
            {
                echo "<tr><td colspan='4'>No orders found for this user.</td></tr>";
            }
        ?>
    </table>
</body>
</html>