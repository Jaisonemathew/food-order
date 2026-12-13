<?php 
    include('../config/constants.php');
    include('partials/login-check.php');

    if (isset($_GET['id']) && verify_csrf_token($_GET['csrf_token'] ?? null))
    {
        $id = (int)$_GET['id'];

        $sel = mysqli_prepare($conn, "SELECT image_name FROM tbl_category WHERE id = ?");
        mysqli_stmt_bind_param($sel, "i", $id);
        mysqli_stmt_execute($sel);
        $res_sel = mysqli_stmt_get_result($sel);
        $row = $res_sel ? mysqli_fetch_assoc($res_sel) : null;
        mysqli_stmt_close($sel);

        if ($row && !empty($row['image_name'])) {
            remove_image_safe(__DIR__ . '/../images/category', $row['image_name']);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM tbl_category WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        $res = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if($res)
        {
            $_SESSION['delete'] = "<div class='success'>Category Deleted Successfully.</div>";
        }
        else
        {
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Category.</div>";
        }
        header('location:'.SITEURL.'admin/manage-category.php');
        exit;
    }
    else
    {
        $_SESSION['delete'] = "<div class='error'>Unauthorized or invalid request.</div>";
        header('location:'.SITEURL.'admin/manage-category.php');
        exit;
    }
?>
