<?php include_once("../includes/adminsidebar.php") ?>
    <?php
    include("../../includes/config.php");
    if (isset($_POST["category-btn"])) {
        $c_name = $_POST["cname"];
        $c_img = $_FILES["cimage"]["name"];
        $path = '../uploads/categories_image/';
        $imgTypes = ["png", "jpeg", "jpg", "avif", "webp"];
        $type = $_FILES["cimage"]["type"];
        $checkQuery = "SELECT cname FROM category WHERE cname = '$c_name'";
        $check = mysqli_query($conn, $checkQuery);
        if (mysqli_num_rows($check) > 0) {
                $error_msg = "Category Already Exist...";
                $error_color = "alert-danger";
        } else {
            $image_full_name = $c_name . "-" . rand() . "-" . $c_img;
            move_uploaded_file($_FILES["cimage"]["tmp_name"], $path . $image_full_name);
            $createCategory = "INSERT INTO category(cname,cimage) VALUES ('$c_name','$image_full_name')";
            $result = mysqli_query($conn, $createCategory) or die("query failed");
            if ($result) {
                    $error_msg = "Category Created Successfully...";
                    $error_color = "alert-success";
            } else {
                    $error_msg = "Something Went Wrong Creating Category...";
                    $error_color = "alert-danger";
            }
        }
    }
    ?>
<main class="main-content">
    <div class="container">
        <h1 class="display-4 text-start mt-3 mb-5 ">Create New Category</h1>
        <?php if(isset($error_msg)){?> 
        <div class="alert <?php echo $error_color ?> alert-dismissible fade show w-50" role="alert">
            <strong><?php echo  $error_msg ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php }?>
        <div class="card mt-2 bg-dark-subtle w-75">
            <form method="post" enctype="multipart/form-data">
                <div class="container ">
                    <div class="row">
                        <div class="col-lg-10">
                            <label class="form-label fs-5 mt-3 ms-2">Name</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="cname">
                                <label class="input-group-text">
                                    <div class="fa-solid fa-list"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-10">
                            <label class="form-label fs-5 mt-3 ms-2">Image</label>
                            <div class="input-group">
                                <input type="file" class="form-control" name="cimage">
                                <label class="input-group-text">
                                    <div class="fa-solid fa-image"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button class="mt-3 btn btn-primary" name="category-btn">Create + </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
<?php include_once("../includes/adminfooter.php"); ?>