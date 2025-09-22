<?php include_once("../includes/adminsidebar.php") ?>
<?php
include("../../includes/config.php");
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT * FROM category WHERE cid = $id";
    $res = mysqli_query($conn, $query);

    if (isset($_POST["category-btn"])) {
        $c_id = $_POST["id"];
        $c_name = $_POST["c_name"];
        $c_img = $_FILES["c_image"]["name"];
        $chk_query = "SELECT cname FROM category  WHERE NOT cid = $c_id";
        $chk_res = mysqli_query($conn, $chk_query);
        $existingCategory = mysqli_fetch_assoc($chk_res);
        if ($existingCategory["cname"] == $c_name) {
            $error_msg = "Category Already Exist...";
            $error_color = "alert-danger";
        } else {
            $old_image = "SELECT cimage FROM category WHERE cid = $c_id";
            $image_res = mysqli_query($conn, $old_image);
            $image = mysqli_fetch_assoc($image_res);
            if (empty($c_img)) {
                $c_img = $image["cimage"];
            } else {
                $path = '../uploads/categories_image/' . trim($image["cimage"]) ;
                if (file_exists($path )) {
                        unlink($path);
                        move_uploaded_file($_FILES["c_image"]["tmp_name"],'../uploads/categories_image/'. $c_img);
                } else {
                    $error_msg = "Category Already Exist...";
                    $error_color = "alert-danger";
                }
            }
            $image_full_name = $c_name . "-" . rand() . "-" . $c_img;
            $update = "UPDATE category SET cname = '$c_name' , cimage = '$c_img' WHERE cid = $c_id";
            $result = mysqli_query($conn, $update);
            if ($result) {
                $error_msg = "Category Updated Successfully...";
                $error_color = "alert-success";
            }
        }
        // $check = mysqli_query($conn, $checkQuery);
        // if (mysqli_num_rows($check) > 0) {
        //         $error_msg = "Category Already Exist...";
        //         $error_color = "alert-danger";
        // }else{
        //     echo "great";
        // }
        // elseif(empty($c_img)){
        //     echo "what ?";
        // }
        // else {
        //     $image_full_name = $c_name . "-" . rand() . "-" . $c_img;
        //     move_uploaded_file($_FILES["cimage"]["tmp_name"], $path . $image_full_name);
        //     $createCategory = "UPDATE category set cname = '$c_name' , cimage = '$image_full_name' ";
        //     $result = mysqli_query($conn, $createCategory) or die("query failed");
        //     if ($result) {
        //             $error_msg = "Category Updated Successfully...";
        //             $error_color = "alert-success";
        //     } else {
        //             $error_msg = "Something Went Wrong Creating Category...";
        //             $error_color = "alert-danger";
        //     }
        // }
    }
?>
    <main class="main-content">
        <div class="container">
            <h1 class="display-4 text-start mt-3 mb-5 ">Update Category</h1>
            <?php if (isset($error_msg)) { ?>
                <div class="alert <?php echo $error_color ?> alert-dismissible fade show w-50" role="alert">
                    <strong><?php echo  $error_msg ?></strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php } ?>
            <div class="card mt-2 bg-dark-subtle w-75">
                <form method="post" enctype="multipart/form-data">
                    <?php
                    if (mysqli_num_rows($res) > 0) {
                        $cat = mysqli_fetch_assoc($res); ?>
                        <div class="container ">
                            <div class="row">
                                <input type="hidden" name="id" value="<?php echo $cat["cid"] ?>">
                                <div class="col-lg-8">
                                    <label class="form-label fs-5 mt-3 ms-2">Name</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="c_name" value="<?php echo $cat["cname"]; ?>" required>
                                        <label class="input-group-text">
                                            <div class="fa-solid fa-list"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row  align-items-center mt-2">
                                <div class="col-lg-8">
                                    <label class="form-label fs-5 mt-3 ms-2">Image</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" name="c_image">
                                        <label class="input-group-text">
                                            <div class="fa-solid fa-image"></div>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-lg-4 mt-5">
                                    <img src="/my_shop/admin/uploads/categories_image/<?php echo $cat["cimage"] ?>" alt="image" class="rounded-circle" style="aspect-ratio: 1; height: 100px; width: 100px;">
                                </div>
                            </div>

                    <?php
                    }
                } else {
                    echo "something Went Wrong";
                }
                    ?>
                    <div>
                        <button class="mt-3 btn btn-primary" type="submit" name="category-btn">Update </button>
                    </div>
                        </div>
                </form>
            </div>
        </div>
    </main>

    <?php include_once("../includes/adminfooter.php"); ?>