<?php
session_start();
session_unset();
session_destroy();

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
?>
