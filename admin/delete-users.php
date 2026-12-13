<?php 
    include('../config/constants.php');
    include('partials/login-check.php');

    if (!isset($_GET['id']) || !verify_csrf_token($_GET['csrf_token'] ?? null)) {
        $_SESSION['delete'] = "<div class='error'>Unauthorized or invalid request.</div>";
        header('location:'.SITEURL.'admin/manage-users.php');
        exit;
    }

    $id = (int)$_GET['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $res = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if($res)
    {
        $_SESSION['delete'] = "<div class='success'>User Deleted Successfully.</div>";
    }
    else
    {
        $_SESSION['delete'] = "<div class='error'>Failed to Delete User. Try Again Later.</div>";
    }
    header('location:'.SITEURL.'admin/manage-users.php');
    exit;
?>
