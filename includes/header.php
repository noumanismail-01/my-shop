<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  <link rel="stylesheet" href="/my_shop/css/fontawesome.css">
  <link rel="stylesheet" href="/my_shop/css/bootstrap.min.css">
  <link rel="stylesheet" href="/my_shop/css/style.css">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold display-6" href="/my_shop/">My Shop</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse " id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fs-5">
          <li class="nav-item">
            <a class="btn btn-info m-1 " aria-current="page" href="/my_shop/"> Home</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-info m-1" href="/my_shop/about.php"> About Us</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-info m-1" href="/my_shop/shop.php"> Shop </a>
          </li>
          &nbsp;
          <?php if(!isset($_SESSION["username"])){?>
          <li class="nav-item">
            <a class="btn btn-primary m-1" href="/my_shop/login.php">Login</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-success m-1" href="/my_shop/signin.php">signin</a>
          </li>
          <?php  } ?>
          &nbsp;
          <li class="nav-item">
            <a href="nav-link" href="">
              <button class="btn btn-secondary m-1">search <i class="fa-solid fa-magnifying-glass"></i></button>
            </a>
          </li>
          <?php if (isset($_SESSION["username"])) { ?>
          <li class="nav-item">
            <button class="btn btn-primary m-1">Welcome </button>
          </li>
          <li class="nav-item">
            <a class="btn btn-success m-1" href="/my_shop/logout.php">signin</a>
          </li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>