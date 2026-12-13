<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Admin</h1>

        <br><br>

        <?php 
            $id = (int)($_GET['id'] ?? 0);

            $stmt = mysqli_prepare($conn, "SELECT * FROM tbl_admin WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $row = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($stmt);

            if($row)
            {
                $full_name = $row['full_name'];
                $username = $row['username'];
            }
            else
            {
                header('location:'.SITEURL.'admin/');
                exit;
            }
        
        ?>


        <form action="" method="POST">
            <?php echo csrf_field(); ?>

            <table class="tbl-30">
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="full_name" value="<?php echo e($full_name); ?>">
                    </td>
                </tr>

                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" value="<?php echo e($username); ?>">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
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
            header('location:'.SITEURL.'admin/');
            exit;
        }

        $id = (int)($_POST['id'] ?? 0);
        $full_name = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');

        $stmt = mysqli_prepare($conn, "UPDATE tbl_admin SET full_name = ?, username = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $full_name, $username, $id);
        $res = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if($res)
        {
            $_SESSION['update'] = "<div class='success'>Admin Updated Successfully.</div>";
        }
        else
        {
            $_SESSION['update'] = "<div class='error'>Failed to Update Admin.</div>";
        }
        header('location:'.SITEURL.'admin/');
        exit;
    }

?>


<?php include('partials/footer.php'); ?>