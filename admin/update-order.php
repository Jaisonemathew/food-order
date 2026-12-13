<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Order</h1>
        <br><br>


        <?php 
        
            //CHeck whether id is set or not
            if(isset($_GET['id']))
            {
                $id = (int)$_GET['id'];

                $stmt = mysqli_prepare($conn, "SELECT * FROM tbl_order WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                mysqli_stmt_close($stmt);

                if($row)
                {
                    $food = $row['food'];
                    $price = (float)$row['price'];
                    $qty = (int)$row['qty'];
                    $status = $row['status'];
                }
                else
                {
                    header('location:'.SITEURL.'admin/manage-order.php');
                    exit;
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-order.php');
                exit;
            }
        
        ?>

        <form action="" method="POST">
            <?php echo csrf_field(); ?>
        
            <table class="tbl-30">
                <tr>
                    <td>Food Name</td>
                    <td><b> <?php echo e($food); ?> </b></td>
                </tr>

                <tr>
                    <td>Price</td>
                    <td>
                        <b> ₹ <?php echo e($price); ?></b>
                    </td>
                </tr>

                <tr>
                    <td>Qty</td>
                    <td>
                        <input type="number" name="qty" min="1" value="<?php echo (int)$qty; ?>">
                    </td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status">
                            <option <?php if($status=="Ordered"){echo "selected";} ?> value="Ordered">Ordered</option>
                            <option <?php if($status=="On Delivery"){echo "selected";} ?> value="On Delivery">On Delivery</option>
                            <option <?php if($status=="Delivered"){echo "selected";} ?> value="Delivered">Delivered</option>
                            <option <?php if($status=="Cancelled"){echo "selected";} ?> value="Cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <input type="submit" name="submit" value="Update Order" class="btn-secondary">
                    </td>
                </tr>
            </table>
        
        </form>


        <?php 
            //CHeck whether Update Button is Clicked or Not
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['update'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/manage-order.php');
                    exit;
                }

                $id = (int)($_POST['id'] ?? 0);
                $qty = (int)($_POST['qty'] ?? 0);
                $allowed_statuses = ['Ordered', 'On Delivery', 'Delivered', 'Cancelled'];
                $status = in_array($_POST['status'] ?? '', $allowed_statuses, true) ? $_POST['status'] : 'Ordered';

                if ($qty < 1) {
                    $_SESSION['update'] = "<div class='error'>Invalid quantity.</div>";
                    header('location:'.SITEURL.'admin/manage-order.php');
                    exit;
                }

                // Fetch price from DB instead of trusting POST
                $sel = mysqli_prepare($conn, "SELECT price FROM tbl_order WHERE id = ?");
                mysqli_stmt_bind_param($sel, "i", $id);
                mysqli_stmt_execute($sel);
                $res_sel = mysqli_stmt_get_result($sel);
                $row_sel = $res_sel ? mysqli_fetch_assoc($res_sel) : null;
                mysqli_stmt_close($sel);

                if (!$row_sel) {
                    $_SESSION['update'] = "<div class='error'>Order not found.</div>";
                    header('location:'.SITEURL.'admin/manage-order.php');
                    exit;
                }

                $total = (float)$row_sel['price'] * $qty;

                $stmt2 = mysqli_prepare($conn, "UPDATE tbl_order SET qty = ?, total = ?, status = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt2, "idsi", $qty, $total, $status, $id);
                $res2 = mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                if($res2)
                {
                    $_SESSION['update'] = "<div class='success'>Order Updated Successfully.</div>";
                }
                else
                {
                    $_SESSION['update'] = "<div class='error'>Failed to Update Order.</div>";
                }
                header('location:'.SITEURL.'admin/manage-order.php');
                exit;
            }
        ?>


    </div>
</div>

<?php include('partials/footer.php'); ?>
