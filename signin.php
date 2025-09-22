<?php include_once "includes/header.php" ?>
<?php 
    include("includes/config.php");
    if(isset($_POST["signin"])){
        $username = $_POST["username"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $pass = $_POST["password"];
        $chkPass = $_POST["chkpass"];
        $chkEmailQuery = "SELECT email FROM users WHERE email = '$email'";
        $emailExist = mysqli_query($conn,$chkEmailQuery);
        if(mysqli_num_rows($emailExist) > 0){
            echo '<div class="container m-auto my-2 alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Email Alerady Exist</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';        
        }
        if($pass != $chkPass){
            echo '<div class="container m-auto my-2 alert alert-warning alert-dismissible fade show" role="alert">
                    <strong>Password Does not Match</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';        
        }
        if($pass == $chkPass && mysqli_num_rows($emailExist) == 0){
            $postUser = "INSERT INTO users(username,email,pass) VALUE('$username','$email','$pass')";
            $result = mysqli_query($conn,$postUser) or die("my sqli error ");
            if($result){
                echo '
                <script>
                    setTimeout(() => {
                        document.querySelector(".loading-effect").style.display = "flex";
                        setTimeout(() =>{
                        document.querySelector(".loading-effect").style.display = "none";
                        window.location.href = "/my_shop/login.php"
                        },2000);
                    }, 1000);
                </script>';
            }else{
                echo '<div class="container m-auto my-2 alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Query Failed</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>';        
        }
        }

    }
?>
<div class="loading-effect ">
    <p class="display-1">User Created Successfully</p>
    <p class="display-1">MY SHOP...</p>
</div>
<main class="signup ">
    <div class="container  border rounded-3 m-3 bg-dark-subtle">
        <div class="row d-flex align-items-center justify-content-center">
            <div class="col-lg-6 p-0">
                <img src="images/day42-imac-cropped.svg" alt="" class="w-100">
            </div>
            <div class="col-lg-6">
                <form method="post" class="mt-3 ">
                    <div class="row ">
                        <h1 class="m-3 fw-bold display-4">Sign Up</h1>
                        <div class="input-group mb-3">
                            <span class="input-group-text fs-3 fa-solid fa-user text-primary-emphasis" ></span>
                            <input type="text" class="form-control" placeholder="Enter Your Username *" name="username">

                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text fs-3 fa-solid fa-mobile text-primary-emphasis" ></span>
                                <input type="tel" class="form-control " placeholder="Enter Your Phone Number " name="phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text fs-3 fa-solid fa-envelope text-primary-emphasis" ></span>
                                <input type="email" class="form-control" placeholder="Enter Your Email Address *" name="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text fs-3 fa-solid fa-lock text-primary-emphasis" ></span>
                                <input type="password" class="form-control" placeholder="Enter Your Password *" name="password" id="toggle-pass-one">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <span class="input-group-text fs-3 fa-solid fa-key text-primary-emphasis" ></span>
                                <input type="password" class="form-control" placeholder="Confirm Your Password" name="chkpass" id="toggle-pass-two">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" value="" id="checkNativeSwitch" switch>
                                <label class="form-check-label" for="checkNativeSwitch">
                                    Show Password
                                </label>
                            </div>
                        </div>
                        <div class="ms-1">
                            <button class="btn btn-primary mb-3" name="signin">Sign In</button>
                        </div>
                        <p>already Have an account <a href="/my_shop/login.php">Login</a></p>

                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    let switches = document.getElementById("checkNativeSwitch");
    let toggle1 = document.getElementById("toggle-pass-one");
    let toggle2 = document.getElementById("toggle-pass-two");
    switches.addEventListener("change",function(){
        if(this.checked){
            toggle1.type = 'text';
            toggle2.type = 'text';
        }else{
            toggle1.type = 'password'
            toggle2.type = 'password'
        }
    })
</script>
<?php include_once "includes/footer.php" ?>