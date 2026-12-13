<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update User</h1>

        <br><br>

        <?php 
            $id = (int)($_GET['id'] ?? 0);

            $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($stmt);

            if($row)
            {
                $full_name = $row['customer_name'];
                $username = $row['username'];
                $customer_email = $row['customer_email'];
                $customer_contact = $row['customer_contact'];
                $customer_address = $row['customer_address'];
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-users.php');
                exit;
            }
        
        ?>


        <form action="" method="POST">
            <?php echo csrf_field(); ?>

            <table class="tbl-30">
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="customer_name" value="<?php echo e($full_name); ?>">
                    </td>
                </tr>

                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" value="<?php echo e($username); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Email: </td>
                    <td>
                        <input type="text" name="customer_email" value="<?php echo e($customer_email); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Contact: </td>
                    <td>
                        <input type="text" name="customer_contact" value="<?php echo e($customer_contact); ?>">
                    </td>
                </tr>
                <tr>
                    <td>Address: </td>
                    <td>
                        <input type="text" name="customer_address" value="<?php echo e($customer_address); ?>">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <input type="submit" name="submit" value="Update User" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>
    </div>
</div>

<?php 

    //Check whether the Submit Button is Clicked or not
    if(isset($_POST['submit']))
    {
        if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
            $_SESSION['update'] = "<div class='error'>Invalid request.</div>";
            header('location:'.SITEURL.'admin/manage-users.php');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $full_name = trim($_POST['customer_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $customer_email = trim($_POST['customer_email'] ?? '');
        $customer_contact = trim($_POST['customer_contact'] ?? '');
        $customer_address = trim($_POST['customer_address'] ?? '');

        $stmt = mysqli_prepare($conn, "UPDATE users SET customer_name = ?, username = ?, customer_email = ?, customer_contact = ?, customer_address = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssssi", $full_name, $username, $customer_email, $customer_contact, $customer_address, $id);
        $res = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if($res)
        {
            $_SESSION['update'] = "<div class='success'>User Updated Successfully.</div>";
        }
        else
        {
            $_SESSION['update'] = "<div class='error'>Failed to Update User.</div>";
        }
        header('location:'.SITEURL.'admin/manage-users.php');
        exit;
    }

?>


<?php include('partials/footer.php'); ?>