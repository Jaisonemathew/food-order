
<?php include('partials-front/menu.php'); ?>

<?php 
    //CHeck whether food id is set or not
    if(isset($_GET['food_id']))
    {
        //Get the Food id and details of the selected food
        $food_id = (int)$_GET['food_id'];

        //Get the DEtails of the SElected Food
        $stmt = mysqli_prepare($conn, "SELECT * FROM tbl_food WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $food_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if($row)
        {
            $title = $row['title'];
            $price = (float)$row['price'];
            $image_name = $row['image_name'];
        }
        else
        {
            header('location:'.SITEURL);
            exit;
        }
    }
    else
    {
        header('location:'.SITEURL);
        exit;
    }
?>

<!-- fOOD sEARCH Section Starts Here -->
<section class="food-order">
    <div class="container">        
        <h2 class="text-center text-white">Please confirm to place order</h2>

        <form action="" method="POST" class="order">
            <?php echo csrf_field(); ?>
            <fieldset>
                <legend style="color:white;">Selected Food</legend>

                <div class="food-menu-img">
                    <?php 
                    
                        //CHeck whether the image is available or not
                        if($image_name=="")
                        {
                            //Image not Availabe
                            echo "<div class='error'>Image not Available.</div>";
                        }
                        else
                        {
                            //Image is Available
                            ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo e($image_name); ?>" alt="<?php echo e($title); ?>" class="img-responsive img-curve">
                            <?php
                        }
                    
                    ?>
                    
                </div>

                <div class="food-menu-desc">
                    <h3 style="color:white;"><?php echo e($title); ?></h3>
                    <p class="food-price" style="color:white;">₹<?php echo e($price); ?></p>

                    <div class="order-label" style="color:white;">Quantity</div>
                    <input type="number" name="qty" class="input-responsive" value="1" min="1" required>
                    
                </div>

            </fieldset>
            
            <fieldset>
                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary">
            </fieldset>

        </form>

        <?php 

            //CHeck whether submit button is clicked or not
            if(isset($_POST['submit']))
            {
                if(empty($_SESSION["u_id"]))
                {
                    header('location:login.php');
                    exit;
                }
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['order'] = "<div class='error text-center'>Invalid request.</div>";
                    header('location:'.SITEURL);
                    exit;
                }

                // Use server-side food title and price from database, never trust POST values
                $qty = (int)($_POST['qty'] ?? 0);
                if ($qty < 1) {
                    $_SESSION['order'] = "<div class='error text-center'>Invalid quantity.</div>";
                    header('location:'.SITEURL);
                    exit;
                }

                $food = $title;
                $total = $price * $qty;
                $order_date = date("Y-m-d h:i:sa");
                $status = "Ordered";
                $u_id = (int)$_SESSION["u_id"];

                $stmt2 = mysqli_prepare($conn, "INSERT INTO tbl_order (food, price, qty, total, order_date, status, u_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt2, "sdidssi", $food, $price, $qty, $total, $order_date, $status, $u_id);
                $res2 = mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                if($res2==true)
                {
                    $_SESSION['order'] = "<div class='success text-center'>Food Ordered Successfully.</div>";
                    header('location:'.SITEURL);
                    exit;
                }
                else
                {
                    $_SESSION['order'] = "<div class='error text-center'>Failed to Order Food.</div>";
                    header('location:'.SITEURL);
                    exit;
                }
            }
        ?>

    </div>
</section>
<!-- fOOD sEARCH Section Ends Here -->

<?php include('partials-front/footer.php'); ?>