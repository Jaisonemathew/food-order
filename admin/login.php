<?php
include('../config/constants.php');

$login_error = '';

if (isset($_POST['submit'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $login_error = 'Invalid request. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $raw_password = $_POST['password'] ?? '';

        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM tbl_admin WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        $authenticated = false;
        if ($row) {
            $stored_hash = $row['password'];
            if (password_verify($raw_password, $stored_hash)) {
                $authenticated = true;
            } elseif (strlen($stored_hash) === 32 && ctype_xdigit($stored_hash) && hash_equals($stored_hash, md5($raw_password))) {
                $authenticated = true;
                // Upgrade legacy MD5 hash to password_hash()
                $new_hash = password_hash($raw_password, PASSWORD_DEFAULT);
                $upd = mysqli_prepare($conn, "UPDATE tbl_admin SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($upd, "si", $new_hash, $row['id']);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }
        }

        if ($authenticated) {
            session_regenerate_id(true);
            $_SESSION['login'] = "<div class='success'>Login Successful.</div>";
            $_SESSION['user'] = $row['username'];
            header('location:' . SITEURL . 'admin/');
            exit;
        } else {
            $login_error = "Username or Password is incorrect.\\nTry again.";
        }
    }
}
?>

<html>
    <head>
        <title>Login - Food Order System</title>
        <link rel="stylesheet" href="../css/adminlogin.css">
    </head>

    <body>
        
        <div class="login">
            <br><br><br>
            <h2 class="text-center">Admin Login</h2>
            <br><br>

            <?php 
                if(isset($_SESSION['login']))
                {
                    echo $_SESSION['login'];
                    unset($_SESSION['login']);
                }

                if(isset($_SESSION['no-login-message']))
                {
                    echo $_SESSION['no-login-message'];
                    unset($_SESSION['no-login-message']);
                }
            ?>
            <br><br>
            <div class="container">
            <div class="myform">
            <!-- Login Form Starts HEre -->
            <form action="" method="POST">
            <?php echo csrf_field(); ?>
            Username: <br>
            <input type="text" name="username" placeholder="Enter Username"><br><br>

            Password: <br>
            <input type="password" name="password" placeholder="Enter Password"><br><br>

            <input type="submit" name="submit" value="Login" class="btn-primary">
            <br><br>
            </form>
            </div>
            <div class="image">
      <img src="../images/image.jpg">
    </div>
            </div>
            <!-- Login Form Ends HEre -->
        </div>

        <?php if ($login_error !== ''): ?>
        <script type="text/javascript">alert(<?php echo json_encode($login_error); ?>);</script>
        <?php endif; ?>

    </body>
</html>
