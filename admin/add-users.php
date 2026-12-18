<?php
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/partials/login-check.php';

if (isset($_POST['submit'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $_SESSION['add'] = "<div class='error'>Invalid request.</div>";
        header("location:" . SITEURL . 'admin/add-users.php');
        exit;
    }

    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $full_name = trim($_POST['customer_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $customer_email = trim($_POST['customer_email'] ?? '');
    $customer_contact = preg_replace('/\D+/', '', $_POST['customer_contact'] ?? '');
    $customer_address = trim($_POST['customer_address'] ?? '');

    if ($username === '' || $customer_contact === '' || strlen($customer_contact) > 15) {
        $_SESSION['add'] = "<div class='error'>Please provide a valid username and numeric phone number.</div>";
        header("location:" . SITEURL . 'admin/add-users.php');
        exit;
    }

    try {
        $stmt = mysqli_prepare($conn, "INSERT INTO `users` (`username`, `password`, `customer_name`, `customer_email`, `customer_contact`, `customer_address`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, current_timestamp())");
        mysqli_stmt_bind_param($stmt, "ssssss", $username, $password, $full_name, $customer_email, $customer_contact, $customer_address);
        $res = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($res) {
            $_SESSION['add'] = "<div class='success'>User Added Successfully.</div>";
            header("location:" . SITEURL . 'admin/manage-users.php');
            exit;
        }
    } catch (mysqli_sql_exception $ex) {
        $msg = ($ex->getCode() === 1062) ? 'Username already exists.' : 'Failed to Add User.';
        $_SESSION['add'] = "<div class='error'>" . e($msg) . "</div>";
        header("location:" . SITEURL . 'admin/add-users.php');
        exit;
    }

    $_SESSION['add'] = "<div class='error'>Failed to Add User.</div>";
    header("location:" . SITEURL . 'admin/add-users.php');
    exit;
}

include('partials/menu.php');
?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add User</h1>

        <br><br>

        <?php 
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }
        ?>

        <form action="" method="POST">
            <?php echo csrf_field(); ?>

            <table class="tbl-30">
                <tr>
                    <td>Username: </td>
                    <td>
                        <input type="text" name="username" placeholder="User name">
                    </td>
                </tr>
                <tr>
                    <td>Password: </td>
                    <td>
                        <input type="password" name="password" placeholder="User Password">
                    </td>
                </tr>
                <tr>
                    <td>Full Name: </td>
                    <td>
                        <input type="text" name="customer_name" placeholder="Full Name">
                    </td>
                </tr>
                <tr>
                    <td>Email: </td>
                    <td>
                        <input type="text" name="customer_email" placeholder="User email">
                    </td>
                </tr>
                <tr>
                    <td>Contact: </td>
                    <td>
                        <input type="text" name="customer_contact" placeholder="User contact">
                    </td>
                </tr>
                <tr>
                    <td>Address: </td>
                    <td>
                        <input type="text" name="customer_address" placeholder="User address">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add User" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php include('partials/footer.php'); ?>
