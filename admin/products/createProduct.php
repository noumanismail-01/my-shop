<?php include_once("../includes/adminsidebar.php") ?>
<main class="main-content">
    <div class="container">
        <h1 class="display-4 text-start mt-3 mb-5">Create New Product</h1>
        <div class="card mt-2 bg-dark-subtle ">
            <form method="post" enctype="multipart/form-data">
                <div class="container ">
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Name</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="cname" >
                                <label for="" class="input-group-text"><div class="fa-solid fa-box"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Price</label>
                            <div class="input-group">
                                <input type="text" class="form-control" name="cprice" >
                                <label for="" class="input-group-text"><div class="fa-solid fa-dollar"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Category</label>
                            <div class="input-group">
                                <select name="ccategory" class="form-select">
                                    <option value="" selected disabled>--Select Shirt Category--</option>
                                    <option value="">Polo</option>
                                </select>
                                <label for="" class="input-group-text"><div class="fa-solid fa-shirt"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Size</label>
                            <div class="input-group">
                                <select name="csize" class="form-select">
                                    <option value="" selected disabled>--Select Shirt Size--</option>
                                    <option value="">S</option>
                                    <option value="">M</option>
                                    <option value="">L</option>
                                    <option value="">XL</option>
                                </select>
                                <label for="" class="input-group-text"><div class="fa-solid fa-up-right-and-down-left-from-center"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Colors</label>
                            <div class="input-group">
                                <input type="text" name="ccolor" class="form-control">
                                <label for="" class="input-group-text"><div class="fa-solid fa-palette"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Image</label>
                            <div class="input-group">
                                <input type="file" class="form-control" name="cimage" >
                                <label for="" class="input-group-text"><div class="fa-solid fa-image"></div></label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <label for="" class="form-label fs-5 mt-3 ms-2">Description</label>
                            <textarea name="cdescription" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                    <div>
                        <button class="mt-3 btn btn-primary">Create + </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
<?php include_once("../includes/adminfooter.php"); ?>