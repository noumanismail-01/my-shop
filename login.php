<?php include_once "includes/header.php" ?>
<?php 
include("includes/config.php");
if(isset($_POST["login"])){
    $email = $_POST["email"];
    $password = $_POST["password"];
    $validateQuery = "SELECT * FROM users WHERE email = '$email' AND pass = '$password'";
    $validate = mysqli_query($conn,$validateQuery);
    if(mysqli_num_rows($validate)> 0){
        foreach ($validate as $value) {
            $_SESSION["username"] = $value["username"];
             $_SESSION["role"] = $value["role"];
            if($value["role"] == "admin"){
                 echo '
                <script>
                    setTimeout(() => {
                        document.querySelector(".loading-effect").style.display = "flex";
                        setTimeout(() =>{
                        document.querySelector(".loading-effect").style.display = "none";
                        window.location.href = "/my_shop/admin/index.php"
                        },2000);
                    }, 1000);
                </script>';
            }else{
                 echo '
                <script>
                    setTimeout(() => {
                        document.querySelector(".loading-effect").style.display = "flex";
                        setTimeout(() =>{
                        document.querySelector(".loading-effect").style.display = "none";
                        window.location.href = "/my_shop/index.php"
                        },2000);
                    }, 1000);
                </script>';
            }
        }
    }else{
        echo '<div class="container m-auto my-2 alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Email or Password is Incorrect</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }

}
?>
<div class="loading-effect ">
    <p class="display-1">Welcome To</p>
    <p class="display-1">MY SHOP...</p>
</div>
<main class="login">
    <div class="container  border rounded-3 m-3 bg-dark-subtle">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="col-lg-6 p-0">
                <img src="images/day40-powerbook-100-cropped (1).svg" alt="" class="w-100">
            </div>
            <div class="col-lg-6 ">
                <h1 class="m-3 fw-bold display-4">Login</h1>
                <form method="post" class="mt-3 ">
                    <div class="row ">
                        <div class="input-group mb-3">
                            <span class="input-group-text fs-3 fa-solid fa-envelope text-primary-emphasis" id="basic-addon2"></span>
                            <input type="email" class="form-control" placeholder="Enter Your Email Address *" name="email" required>
                        </div>
                        <div class="input-group mb-3">
                            <span class="input-group-text fs-3 fa-solid fa-lock text-primary-emphasis" id="basic-addon2"></span>
                            <input type="password" id="password-input" class="form-control" placeholder="Enter Your password *" name="password" required>
                            <span class="input-group-text fs-3" id="password-btn"><i class="fa-solid fa-eye fa-xs" id="icon" ></i></span>
                        </div>
                        <div class="ms-1">
                            <button class="btn btn-primary mb-3" name="login">Login</button>
                        </div>
                        <p>don't have an account <a href="/my_shop/signin.php">Sign In</a></p>

                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    let passInput = document.getElementById("password-input");
    let passBtn = document.getElementById("password-btn");
    let icon = document.getElementById("icon");
    passBtn.addEventListener("click",function(){
        if(passInput.type == "password"){
            passInput.type = "text"
            icon.classList.remove("fa-eye-slash")
            icon.classList.add("fa-eye")
        }else{
            passInput.type = "password";
            icon.classList.remove("fa-eye")
            icon.classList.add("fa-eye-slash")
        }
    })
</script>
<?php include_once "includes/footer.php" ?>