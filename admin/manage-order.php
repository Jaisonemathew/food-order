<?php include('partials/menu.php'); ?>
    <div class="wrapper">
        <h1>Manage Order</h1>
    </div>

                <br /><br /><br />

                <?php 
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                ?>
                <br><br>

                <table class="content-table">
                    <tr>
                        <th>S.N.</th>
                        <th>Food</th>
                        <th>Price</th>
                        <th>Qty.</th>
                        <th>Total</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Update Orders</th>
                    </tr>

                    <?php 
                        //Get all the orders from database (LEFT JOIN preserves orders for deleted users)
                        $sql = "SELECT tbl_order.*, users.customer_name, users.customer_contact, users.customer_email, users.customer_address FROM tbl_order LEFT JOIN users ON users.id = tbl_order.u_id ORDER BY tbl_order.id DESC";
                        //Execute Query
                        $res = mysqli_query($conn, $sql);
                        //Count the Rows
                        $count = mysqli_num_rows($res);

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
                                $customer_name = $row['customer_name'] ?? 'Deleted User';
                                $customer_contact = $row['customer_contact'] ?? '';
                                $customer_email = $row['customer_email'] ?? '';
                                $customer_address = $row['customer_address'] ?? '';
                                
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
                                                $escaped_status = e($status);
                                                if($status=="Ordered")
                                                {
                                                    echo "<label>$escaped_status</label>";
                                                }
                                                elseif($status=="On Delivery")
                                                {
                                                    echo "<label style='color: orange;'>$escaped_status</label>";
                                                }
                                                elseif($status=="Delivered")
                                                {
                                                    echo "<label style='color: green;'>$escaped_status</label>";
                                                }
                                                elseif($status=="Cancelled")
                                                {
                                                    echo "<label style='color: red;'>$escaped_status</label>";
                                                }
                                                else
                                                {
                                                    echo "<label>$escaped_status</label>";
                                                }
                                            ?>
                                        </td>

                                        <td><?php echo e($customer_name); ?></td>
                                        <td><?php echo e($customer_contact); ?></td>
                                        <td><?php echo e($customer_email); ?></td>
                                        <td><?php echo e($customer_address); ?></td>
                                        <td>
                                            <a href="<?php echo SITEURL; ?>admin/update-order.php?id=<?php echo $id; ?>"><img src="../images/icons/update.png"/></a>
                                        </td>
                                    </tr>

                                <?php

                            }
                        }
                        else
                        {
                            //Order not Available
                            echo "<tr><td colspan='12' class='error'>Orders not Available</td></tr>";
                        }
                    ?>

 
                </table>
 
    


<?php include('partials/footer.php'); ?>