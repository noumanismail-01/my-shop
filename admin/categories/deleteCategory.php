<?php
include_once("../../includes/config.php");
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $selectCategory = "SELECT * FROM category WHERE cid = $id";
    $validate = mysqli_query($conn, $selectCategory);
    if (mysqli_num_rows($validate) > 0) {
        $existingImage = mysqli_fetch_assoc($validate);
        if (file_exists('../uploads/categories_image/' . $existingImage["cimage"])) {
            unlink('../uploads/categories_image/' . $existingImage["cimage"]);
            $query = "DELETE FROM category WHERE cid = $id";
            $res = mysqli_query($conn, $query) or die("Failed to Delete...");
            if ($res) {
                header("location: http://localhost/my_shop/admin/categories/showCategory.php");
            } else {
                echo "<script>alert('Something Went Wrong')</script>";
            }
        }else{
            echo "<script>alert('No Such File')</script>";
        }
    }else{
        echo "<script>alert('No Such Category')</script>";
    }
}
