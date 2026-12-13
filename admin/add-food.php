<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Food</h1>

        <br><br>

        <?php 
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
        
            <table class="tbl-30">

                <tr>
                    <td>Title: </td>
                    <td>
                        <input type="text" name="title" placeholder="Title of the Food">
                    </td>
                </tr>

                <tr>
                    <td>Description: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5" placeholder="Description of the Food."></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Price: </td>
                    <td>
                        <input type="number" name="price">
                    </td>
                </tr>

                <tr>
                    <td>Select Image: </td>
                    <td>
                        <input type="file" name="image">
                    </td>
                </tr>

                <tr>
                    <td>Category: </td>
                    <td>
                        <select name="category">

                            <?php 
                                //Create PHP Code to display categories from Database
                                //1. CReate SQL to get all active categories from database
                                $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                                
                                //Executing qUery
                                $res = mysqli_query($conn, $sql);

                                //Count Rows to check whether we have categories or not
                                $count = mysqli_num_rows($res);

                                //IF count is greater than zero, we have categories else we donot have categories
                                if($count>0)
                                {
                                    //WE have categories
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                        //get the details of categories
                                        $id = $row['id'];
                                        $title = $row['title'];

                                        ?>

                                        <option value="<?php echo (int)$id; ?>"><?php echo e($title); ?></option>

                                        <?php
                                    }
                                }
                                else
                                {
                                    //WE do not have category
                                    ?>
                                    <option value="0">No Category Found</option>
                                    <?php
                                }
                            

                                //2. Display on Drpopdown
                            ?>

                        </select>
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
                        <input type="submit" name="submit" value="Add Food" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

        
        <?php 

            //CHeck whether the button is clicked or not
            if(isset($_POST['submit']))
            {
                if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
                    $_SESSION['add'] = "<div class='error'>Invalid request.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit;
                }

                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $price = (float)($_POST['price'] ?? 0);
                $category = (int)($_POST['category'] ?? 0);
                $featured = (isset($_POST['featured']) && $_POST['featured'] === 'Yes') ? 'Yes' : 'No';
                $active = (isset($_POST['active']) && $_POST['active'] === 'Yes') ? 'Yes' : 'No';
                $image_name = "";

                if(isset($_FILES['image']['name']) && $_FILES['image']['name'] !== "")
                {
                    $upload_res = handle_image_upload($_FILES['image'], __DIR__ . '/../images/food', 'Food-Name-');
                    if (!$upload_res['ok']) {
                        $_SESSION['upload'] = "<div class='error'>" . e($upload_res['error']) . "</div>";
                        header('location:'.SITEURL.'admin/add-food.php');
                        exit;
                    }
                    $image_name = $upload_res['filename'];
                }

                $stmt2 = mysqli_prepare($conn, "INSERT INTO tbl_food (title, description, price, image_name, category_id, featured, active) VALUES (?, ?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt2, "ssdsiss", $title, $description, $price, $image_name, $category, $featured, $active);
                $res2 = mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                if($res2)
                {
                    $_SESSION['add'] = "<div class='success'>Food Added Successfully.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit;
                }
                else
                {
                    $_SESSION['add'] = "<div class='error'>Failed to Add Food.</div>";
                    header('location:'.SITEURL.'admin/manage-food.php');
                    exit;
                }
            }

        ?>


    </div>
</div>

<?php include('partials/footer.php'); ?>