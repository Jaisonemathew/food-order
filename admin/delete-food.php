<?php 
    include('../config/constants.php');
    include('partials/login-check.php');

    if (isset($_GET['id']) && verify_csrf_token($_GET['csrf_token'] ?? null))
    {
        $id = (int)$_GET['id'];

        $sel = mysqli_prepare($conn, "SELECT image_name FROM tbl_food WHERE id = ?");
        mysqli_stmt_bind_param($sel, "i", $id);
        mysqli_stmt_execute($sel);
        $res_sel = mysqli_stmt_get_result($sel);
        $row = $res_sel ? mysqli_fetch_assoc($res_sel) : null;
        mysqli_stmt_close($sel);

        if ($row && !empty($row['image_name'])) {
            remove_image_safe(__DIR__ . '/../images/food', $row['image_name']);
        }

        $stmt = mysqli_prepare($conn, "DELETE FROM tbl_food WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        $res = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if($res)
        {
            $_SESSION['delete'] = "<div class='success'>Food Deleted Successfully.</div>";
        }
        else
        {
            $_SESSION['delete'] = "<div class='error'>Failed to Delete Food.</div>";
        }
        header('location:'.SITEURL.'admin/manage-food.php');
        exit;
    }
    else
    {
        $_SESSION['unauthorize'] = "<div class='error'>Unauthorized Access.</div>";
        header('location:'.SITEURL.'admin/manage-food.php');
        exit;
    }
?>
