<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Category</h1>

        <br><br>

        <?php 
        
            if(isset($_SESSION['add']))
            {
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        
        ?>

        <br><br>

        <!-- Add CAtegory Form Starts -->
        <form action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <table class="tbl-30">
                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Category Title">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Featured: </td>
                    <td>
                        <input type="radio" name="featured" value="Yes"> Yes 
                        <input type="radio" name="featured" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td>Active: </td>
                    <td>
                        <input type="radio" name="active" value="Yes"> Yes 
                        <input type="radio" name="active" value="No"> No 
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Category" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>
        <!-- Add CAtegory Form Ends -->

        <?php 
        
            //CHeck whether the Submit Button is Clicked or Not
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['add'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/add-category.php');
                    exit;
                }

                $title = trim($_POST['title'] ?? '');
                $featured = (isset($_POST['featured']) && $_POST['featured'] === 'Yes') ? 'Yes' : 'No';
                $active = (isset($_POST['active']) && $_POST['active'] === 'Yes') ? 'Yes' : 'No';
                $image_name = "";

                if(isset($_FILES['image']['name']) && $_FILES['image']['name'] !== "")
                {
                    $upload_res = handle_image_upload($_FILES['image'], __DIR__ . '/../images/category', 'Food_Category_');
                    if (!$upload_res['ok']) {
                        $_SESSION['upload'] = "<div class='error'>" . e($upload_res['error']) . "</div>";
                        header('location:'.SITEURL.'admin/add-category.php');
                        exit;
                    }
                    $image_name = $upload_res['filename'];
                }

                $stmt = mysqli_prepare($conn, "INSERT INTO tbl_category (title, image_name, featured, active) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $title, $image_name, $featured, $active);
                $res = mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                if($res)
                {
                    $_SESSION['add'] = "<div class='success'>Category Added Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-category.php');
                    exit;
                }
                else
                {
                    $_SESSION['add'] = "<div class='error'>Failed to Add Category.</div>";
                    header('location:'.SITEURL.'admin/add-category.php');
                    exit;
                }
            }
        
        ?>

    </div>
</div>

<?php include('partials/footer.php'); ?>