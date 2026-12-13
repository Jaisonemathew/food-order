<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Update Category</h1>

        <br><br>


        <?php 
        
            //Check whether the id is set or not
            if(isset($_GET['id']))
            {
                $id = (int)$_GET['id'];
                $stmt = mysqli_prepare($conn, "SELECT * FROM tbl_category WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;
                mysqli_stmt_close($stmt);

                if($row)
                {
                    $title = $row['title'];
                    $current_image = $row['image_name'];
                    $featured = $row['featured'];
                    $active = $row['active'];
                }
                else
                {
                    $_SESSION['no-category-found'] = "<div class='error'>Category not Found.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                    exit;
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
        
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" value="<?php echo e($title); ?>">
                    </td>
                </tr>

                <tr>
                    <td>Current Image: </td>
                    <td>
                        <?php 
                            if($current_image != "")
                            {
                                //Display the Image
                                ?>
                                <img src="<?php echo SITEURL; ?>images/category/<?php echo e($current_image); ?>" width="150px">
                                <?php
                            }
                            else
                            {
                                //Display Message
                                echo "<div class='error'>Image Not Added.</div>";
                            }
                        ?>
                    </td>
                </tr>

                <tr>
                    <td>New Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input <?php if($featured=="Yes"){echo "checked";} ?> type="radio" name="featured" value="Yes"> Yes 

                        <input <?php if($featured=="No"){echo "checked";} ?> type="radio" name="featured" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input <?php if($active=="Yes"){echo "checked";} ?> type="radio" name="active" value="Yes"> Yes 

                        <input <?php if($active=="No"){echo "checked";} ?> type="radio" name="active" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td>
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <input type="submit" name="submit" value="Update Category" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

        <?php 
        
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['update'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                    exit;
                }

                $id = (int)($_POST['id'] ?? 0);
                $title = trim($_POST['title'] ?? '');
                $featured = (isset($_POST['featured']) && $_POST['featured'] === 'Yes') ? 'Yes' : 'No';
                $active = (isset($_POST['active']) && $_POST['active'] === 'Yes') ? 'Yes' : 'No';

                // Fetch current_image from DB instead of trusting POST
                $sel = mysqli_prepare($conn, "SELECT image_name FROM tbl_category WHERE id = ?");
                mysqli_stmt_bind_param($sel, "i", $id);
                mysqli_stmt_execute($sel);
                $res_sel = mysqli_stmt_get_result($sel);
                $row_sel = $res_sel ? mysqli_fetch_assoc($res_sel) : null;
                mysqli_stmt_close($sel);
                $db_current_image = $row_sel ? $row_sel['image_name'] : '';

                $image_name = $db_current_image;
                if(isset($_FILES['image']['name']) && $_FILES['image']['name'] !== "")
                {
                    $upload_res = handle_image_upload($_FILES['image'], __DIR__ . '/../images/category', 'Food_Category_');
                    if (!$upload_res['ok']) {
                        $_SESSION['upload'] = "<div class='error'>" . e($upload_res['error']) . "</div>";
                        header('location:'.SITEURL.'admin/manage-category.php');
                        exit;
                    }
                    $image_name = $upload_res['filename'];
                    if ($db_current_image !== '') {
                        remove_image_safe(__DIR__ . '/../images/category', $db_current_image);
                    }
                }

                $stmt2 = mysqli_prepare($conn, "UPDATE tbl_category SET title = ?, image_name = ?, featured = ?, active = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt2, "ssssi", $title, $image_name, $featured, $active, $id);
                $res2 = mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                if($res2)
                {
                    $_SESSION['update'] = "<div class='success'>Category Updated Successfully.</div>";
                }
                else
                {
                    $_SESSION['update'] = "<div class='error'>Failed to Update Category.</div>";
                }
                header('location:'.SITEURL.'admin/manage-category.php');
                exit;
            }
        
        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>