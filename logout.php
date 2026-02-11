<?php
session_start();
session_destroy();
header("Location: index.php");
?>
<a href="javascript:void(0);" onclick="confirmLogout()" class="nav-link">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>