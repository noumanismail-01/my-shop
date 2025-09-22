<head>
    <link rel="stylesheet" href="/my_shop/css/fontawesome.css">
    <link rel="stylesheet" href="/my_shop/css/bootstrap.min.css">
    <link rel="stylesheet" href="/my_shop/css/style.css">
</head>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark p-0">
        <div class="container-fluid">
            <a class="navbar-brand" href="/my_shop/admin/">My Shop</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <form class="d-flex ms-auto my-2 my-lg-0" role="search">
                    <input class="form-control form-control-sm me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-sm btn-success" type="submit">Search</button>
                </form>
                <ul class="navbar-nav mb-2 mb-lg-0 fs-5">
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNowz5wIJtZw4ZF9ncami62vunvutD3bq7pA&s"
                                 alt="Admin profile" class="admin-profile">
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="admin-sidebar p-1 text-light">
        <ul class="navbar-nav mb-2 mb-lg-0 fs-5">

            <!-- Products -->
            <li class="nav-item">
                <div class="menu-heading px-2 d-flex justify-content-between align-items-center">
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-box-open"></i> Products
                    </a>
                    <i class="fa-regular fa-square-caret-down toggle-btn" role="button"></i>
                </div>
                <div class="menu-items">
                    <ul class="navbar-nav">
                        <li><a href="/my_shop/admin/products/createProduct.php" class="nav-link ms-2"><i class="fa-solid fa-plus"></i> Add Product</a></li>
                        <li><a href="/my_shop/admin/products/showProduct.php" class="nav-link ms-2"><i class="fa-solid fa-boxes-stacked"></i> Show Products</a></li>
                    </ul>
                </div>
            </li>

            <!-- Category -->
            <li class="nav-item">
                <div class="menu-heading px-2 d-flex justify-content-between align-items-center">
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-list"></i> Category
                    </a>
                    <i class="fa-regular fa-square-caret-down toggle-btn" role="button"></i>
                </div>
                <div class="menu-items">
                    <ul class="navbar-nav">
                        <li><a href="/my_shop/admin/categories/createCategory.php" class="nav-link ms-2"><i class="fa-solid fa-plus"></i> Add Category</a></li>
                        <li><a href="/my_shop/admin/categories/showCategory.php" class="nav-link ms-2"><i class="fa-solid fa-boxes-stacked"></i> Show Categories</a></li>
                    </ul>
                </div>
            </li>

            <!-- Orders -->
            <li class="nav-item">
                <div class="menu-heading px-2 d-flex justify-content-between align-items-center">
                    <a href="#" class="nav-link">
                        <i class="fa-solid fa-cart-arrow-down"></i> Orders
                    </a>
                    <i class="fa-regular fa-square-caret-down toggle-btn" role="button"></i>
                </div>
                <div class="menu-items">
                    <ul class="navbar-nav">
                        <li><a href="/my_shop/admin/orders/showOrder.php" class="nav-link ms-2"><i class="fa-solid fa-eye"></i> View Orders</a></li>
                    </ul>
                </div>
            </li>

        </ul>
    </aside>
</header>
<body>
    


