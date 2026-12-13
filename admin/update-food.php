<?php include('partials/menu.php'); ?>

<?php 
    //CHeck whether id is set or not 
    if(isset($_GET['id']))
    {
        $id = (int)$_GET['id'];

        $stmt2 = mysqli_prepare($conn, "SELECT * FROM tbl_food WHERE id = ?");
        mysqli_stmt_bind_param($stmt2, "i", $id);
        mysqli_stmt_execute($stmt2);
        $res2 = mysqli_stmt_get_result($stmt2);
        $row2 = $res2 ? mysqli_fetch_assoc($res2) : null;
        mysqli_stmt_close($stmt2);

        if (!$row2) {
            header('location:'.SITEURL.'admin/manage-food.php');
            exit;
        }

        $title = $row2['title'];
        $description = $row2['description'];
        $price = $row2['price'];
        $current_image = $row2['image_name'];
        $current_category = $row2['category_id'];
        $featured = $row2['featured'];
        $active = $row2['active'];
    }
    else
    {
        header('location:'.SITEURL.'admin/manage-food.php');
        exit;
    }
?>


<div class="main-content">
    <div class="wrapper">
        <h1>Update Food</h1>
        <br><br>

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
                <td>Description: </td>
                <td>
                    <textarea name="description" cols="30" rows="5"><?php echo e($description); ?></textarea>
                </td>
            </tr>

            <tr>
                <td>Price: </td>
                <td>
                    <input type="number" name="price" value="<?php echo e($price); ?>">
                </td>
            </tr>

            <tr>
                <td>Current Image: </td>
                <td>
                    <?php 
                        if($current_image == "")
                        {
                            //Image not Available 
                            echo "<div class='error'>Image not Available.</div>";
                        }
                        else
                        {
                            //Image Available
                            ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo e($current_image); ?>" width="150px">
                            <?php
                        }
                    ?>
                </td>
            </tr>

            <tr>
                <td>Select New Image: </td>
                <td>
                    <input type="file" name="image">
                </td>
            </tr>

            <tr>
                <td>Category: </td>
                <td>
                    <select name="category">

                        <?php 
                            //Query to Get ACtive Categories
                            $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                            //Execute the Query
                            $res = mysqli_query($conn, $sql);
                            //Count Rows
                            $count = mysqli_num_rows($res);

                            //Check whether category available or not
                            if($count>0)
                            {
                                //CAtegory Available
                                while($row=mysqli_fetch_assoc($res))
                                {
                                    $category_title = $row['title'];
                                    $category_id = $row['id'];
                                    
                                    //echo "<option value='$category_id'>$category_title</option>";
                                    ?>
                                    <option <?php if($current_category==$category_id){echo "selected";} ?> value="<?php echo (int)$category_id; ?>"><?php echo e($category_title); ?></option>
                                    <?php
                                }
                            }
                            else
                            {
                                //CAtegory Not Available
                                echo "<option value='0'>Category Not Available.</option>";
                            }

                        ?>

                    </select>
                </td>
            </tr>

            <tr>
                <td>Featured: </td>
                <td>
                    <input <?php if($featured=="Yes") {echo "checked";} ?> type="radio" name="featured" value="Yes"> Yes 
                    <input <?php if($featured=="No") {echo "checked";} ?> type="radio" name="featured" value="No"> No 
                </td>
            </tr>

            <tr>
                <td>Active: </td>
                <td>
                    <input <?php if($active=="Yes") {echo "checked";} ?> type="radio" name="active" value="Yes"> Yes 
                    <input <?php if($active=="No") {echo "checked";} ?> type="radio" name="active" value="No"> No 
                </td>
            </tr>

            <tr>
                <td>
                    <input type="hidden" name="id" value="<?php echo (int)$id; ?>">

                    <input type="submit" name="submit" value="Update Food" class="btn-secondary">
                </td>
            </tr>
        
        </table>
        
        </form>

        <?php 
        
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['update'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit;
                }

                $id = (int)($_POST['id'] ?? 0);
                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $price = (float)($_POST['price'] ?? 0);
                $category = (int)($_POST['category'] ?? 0);
                $featured = (isset($_POST['featured']) && $_POST['featured'] === 'Yes') ? 'Yes' : 'No';
                $active = (isset($_POST['active']) && $_POST['active'] === 'Yes') ? 'Yes' : 'No';

                // Fetch current_image from DB instead of trusting POST
                $sel = mysqli_prepare($conn, "SELECT image_name FROM tbl_food WHERE id = ?");
                mysqli_stmt_bind_param($sel, "i", $id);
                mysqli_stmt_execute($sel);
                $res_sel = mysqli_stmt_get_result($sel);
                $row_sel = $res_sel ? mysqli_fetch_assoc($res_sel) : null;
                mysqli_stmt_close($sel);
                $db_current_image = $row_sel ? $row_sel['image_name'] : '';

                $image_name = $db_current_image;
                if(isset($_FILES['image']['name']) && $_FILES['image']['name'] !== "")
                {
                    $upload_res = handle_image_upload($_FILES['image'], __DIR__ . '/../images/food', 'Food-Name-');
                    if (!$upload_res['ok']) {
                        $_SESSION['upload'] = "<div class='error'>" . e($upload_res['error']) . "</div>";
                        header('location:'.SITEURL.'admin/manage-food.php');
                        exit;
                    }
                    $image_name = $upload_res['filename'];
                    if ($db_current_image !== '') {
                        remove_image_safe(__DIR__ . '/../images/food', $db_current_image);
                    }
                }

                $stmt3 = mysqli_prepare($conn, "UPDATE tbl_food SET title = ?, description = ?, price = ?, image_name = ?, category_id = ?, featured = ?, active = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt3, "ssdsissi", $title, $description, $price, $image_name, $category, $featured, $active, $id);
                $res3 = mysqli_stmt_execute($stmt3);
                mysqli_stmt_close($stmt3);

                if($res3)
                {
                    $_SESSION['update'] = "<div class='success'>Food Updated Successfully.</div>";
                }
                else
                {
                    $_SESSION['update'] = "<div class='error'>Failed to Update Food.</div>";
                }
                header('location:'.SITEURL.'admin/manage-food.php');
                exit;
            }
        
        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>