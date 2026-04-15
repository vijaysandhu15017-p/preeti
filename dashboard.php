

<!DOCTYPE html>
<html lang="en">
<head>
    
    <link rel="stylesheet" href="admin.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
</head>
<body bgcolor="black" text="white">

    <section class="dashboard-middle-area">
        <h4>Hello, Admin</h4>
        <pre><pb>Admin / </pb> <a href="dashboard.php">Dashboard</a></pre> <hr>
        <div>
            <a href="total-students.php" class="linkss">
                <div>
                    <div class="left" style="background-color: #0b97bb;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="right">
                        <h5>Total User<br><b><?php echo $total_student; ?></b></h5>
                    </div>
                </div>
            </a>
            <a href="manage-students.php" class="linkss">
                <div>
                    <div class="left" style="background-color: #e64846;">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="right">
                        <h5>Manage <br> User</h5>
                    </div>
                </div>
            </a>
            <a href="add-student.php" class="linkss">
                <div class="add-student same-div">
                    <div class="left" style="background-color: #1f9544;">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="right">
                        <h5>Add <br>User</h5>
                    </div>
                </div>
            </a>
            <a href="total-course.php" class="linkss">
                <div class="total-course same-div">
                    <div class="left" style="background-color: #D91656;">
                        <i class="fa-solid fa-file"></i>
                    </div>
                    <div class="right">
                        <h5>Total Items<br> <b><?php echo $total_course; ?></b> </h5>
                    </div>
                </div>
            </a>
            <a href="manage-course.php" class="linkss">
                <div class="total-course same-div">
                    <div class="left" style="background-color: #640D5F;">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div class="right">
                        <h5>Manage<br>Items</h5>
                    </div>
                </div>
            </a>
            <a href="add-course.php" class="linkss">
                <div class="total-course same-div">
                    <div class="left" style="background-color: brown;">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="right">
                        <h5>Add<br>Items</h5>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>