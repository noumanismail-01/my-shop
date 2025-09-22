<?php
include_once("../includes/adminsidebar.php");
include_once("../../includes/config.php");

$query = "SELECT * FROM category";
$sql = mysqli_query($conn, $query);

?>
<main class="main-content px-3 pt-3 ">
    <div class="d-flex align-items-center justify-content-between">
        <h1 class="ms-3 fw-bold">All Categories</h1>
        <a type="button" href="/my_shop/admin/categories/createCategory.php" class="btn btn-primary">Create New +</a>
    </div>
    <table class="table table-bordered table-striped table-hover ">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php if (mysqli_num_rows($sql) > 0) {
            while ($cat = mysqli_fetch_assoc($sql)) { ?>
                <tr>
                    <td><?php echo $cat["cid"]; ?></td>
                    <td><?php echo $cat["cname"]; ?></td>
                    <td><img src="../uploads/categories_image/<?php echo $cat['cimage']; ?>" alt=""></td>
                    <td>
                        <a class="btn btn-warning" href="/my_shop/admin/categories/updateCategory.php/?id=<?php echo $cat["cid"];?>">update</a>
                        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#m<?php echo $cat['cid'] ?>">Delete</button>
                        
                        <div class="modal fade" id="m<?php echo $cat['cid'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel"><?php echo $cat["cname"]?></h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="fs-5 text-center fw-semibold text-danger">Are You sure You Want to Delete <strong class="text-dark fw-light fs-4"><?php echo $cat['cname']; ?></strong></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <a type="button" href="/my_shop/admin/categories/deleteCategory.php/?id=<?php echo $cat['cid']; ?>" class="btn btn-danger">Delete</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php }
        } else { ?>
            <tr>
                <td colspan="4">
                    <h1 class="text-center">No Record Found</h1>
                </td>
            </tr>
        <?php } ?>
    </table>
</main>
<?php include_once("../includes/adminfooter.php") ?>