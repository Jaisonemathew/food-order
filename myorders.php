<?php
require_once __DIR__ . '/config/constants.php';
if (empty($_SESSION['u_id'])) {
    header('location:' . SITEURL . 'login.php');
    exit;
}
include('partials-front/menu.php');
?>

<div class="main-content">
    <div class="wrapper">
        <h1 class="text-center">Order Details</h1>

                <br /><br /><br />
                <br><br>
                <center>
                <table class="content-table">
                    <tr>
                        <th>S.N. </th>
                        <th>Food </th>
                        <th>Price </th>
                        <th>Qty. </th>
                        <th>Total </th>
                        <th>Order Date </th>
                        <th>Status </th>
                    </tr>
<hr>
                    <?php 
                        //Get all the orders from database
                        $u_id = (int)$_SESSION['u_id'];
                        $stmt = mysqli_prepare($conn, "SELECT * FROM tbl_order WHERE u_id = ? ORDER BY id DESC");
                        mysqli_stmt_bind_param($stmt, "i", $u_id);
                        mysqli_stmt_execute($stmt);
                        $res = mysqli_stmt_get_result($stmt);
                        $count = $res ? mysqli_num_rows($res) : 0;

                        $sn = 1; //Create a Serial Number and set its initail value as 1
                     
                        if($count>0)
                        {
                            //Order Available
                            while($row=mysqli_fetch_assoc($res))
                            {
                                //Get all the order details
                                $id = (int)$row['id'];
                                $food = $row['food'];
                                $price = $row['price'];
                                $qty = $row['qty'];
                                $total = $row['total'];
                                $order_date = $row['order_date'];
                                $status = $row['status'];

                                ?>

                                    <tr>
                                        <td><?php echo $sn++; ?>. </td>
                                        <td><?php echo e($food); ?></td>
                                        <td><?php echo e($price); ?></td>
                                        <td><?php echo e($qty); ?></td>
                                        <td><?php echo e($total); ?></td>
                                        <td><?php echo e($order_date); ?></td>

                                        <td>
                                            <?php 
                                                // Ordered, On Delivery, Delivered, Cancelled

                                                if($status=="Ordered")
                                                {
                                                    echo "<label>$status</label>";
                                                }
                                                elseif($status=="On Delivery")
                                                {
                                                    echo "<label style='color: orange;'>$status</label>";
                                                }
                                                elseif($status=="Delivered")
                                                {
                                                    echo "<label style='color: green;'>$status</label>";
                                                }
                                                elseif($status=="Cancelled")
                                                {
                                                    echo "<label style='color: red;'>$status</label>";
                                                }
                                            ?>
                                        </td>
                                    </tr>

                                <?php

                            }
                        }
                        else
                        {
                            //Order not Available
                            echo "<tr><td colspan='12' class='error'>You have not placed any orders yet!!!</td></tr>";
                        }
                    ?>

 
                </table>
                </center>
    </div>
    
</div>

<?php include('partials-front/footer.php'); ?>