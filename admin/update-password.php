<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Change Password</h1>
        <br><br>

        <?php 
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        ?>

        <form action="" method="POST">
            <?php echo csrf_field(); ?>
        
            <table class="tbl-30">
                <tr>
                    <td>Current Password: </td>
                    <td>
                        <input type="password" name="current_password" placeholder="Current Password">
                    </td>
                </tr>

                <tr>
                    <td>New Password:</td>
                    <td>
                        <input type="password" name="new_password" placeholder="New Password">
                    </td>
                </tr>

                <tr>
                    <td>Confirm Password: </td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php 

            //CHeck whether the Submit Button is Clicked on Not
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['change-pwd'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/');
                    exit;
                }

                $id = (int)($_POST['id'] ?? 0);
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';

                $stmt = mysqli_prepare($conn, "SELECT password FROM tbl_admin WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                mysqli_stmt_close($stmt);

                $valid_current = false;
                if ($row) {
                    $stored_hash = $row['password'];
                    if (password_verify($current_password, $stored_hash)) {
                        $valid_current = true;
                    } elseif (strlen($stored_hash) === 32 && ctype_xdigit($stored_hash) && hash_equals($stored_hash, md5($current_password))) {
                        $valid_current = true;
                    }
                }

                if ($valid_current)
                {
                    if ($new_password === $confirm_password)
                    {
                        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt2 = mysqli_prepare($conn, "UPDATE tbl_admin SET password = ? WHERE id = ?");
                        mysqli_stmt_bind_param($stmt2, "si", $new_hash, $id);
                        $res2 = mysqli_stmt_execute($stmt2);
                        mysqli_stmt_close($stmt2);

                        if($res2)
                        {
                            $_SESSION['change-pwd'] = "<div class='success'>Password Changed Successfully.</div>";
                        }
                        else
                        {
                            $_SESSION['change-pwd'] = "<div class='error'>Failed to Change Password.</div>";
                        }
                        header('location:'.SITEURL.'admin/');
                        exit;
                    }
                    else
                    {
                        $_SESSION['pwd-not-match'] = "<div class='error'>Password Did not Match.</div>";
                        header('location:'.SITEURL.'admin/');
                        exit;
                    }
                }
                else
                {
                    $_SESSION['user-not-found'] = "<div class='error'>User Not Found or Current Password Incorrect.</div>";
                    header('location:'.SITEURL.'admin/');
                    exit;
                }
            }

?>


<?php include('partials/footer.php'); ?>