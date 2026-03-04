<?php
session_start();

    $_SESSION['user']= "James";
    $_SESSION['year']= 2002;

    print " Hello " . $_SESSION ['user'];
?>
<p><a href=sess2.php>Login</a>