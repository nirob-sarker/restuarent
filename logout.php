<?php
    session_start();
    session_unset();
    session_destroy();

    setcookie('status', '', time() - 3600, "/");
    setcookie('username', '', time() - 3600, "/");

    header('location: ../view/index.php');
    exit();
?>
