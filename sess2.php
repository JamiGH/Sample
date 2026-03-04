<?php
session_start();
if (!empty($_SESSION['user'])) {
print "Welcome " . $_SESSION ['user'];

}
else
exit ("Terminated <a href=sess1.php>Login</a>");


?>
<p><a href=sess3.php>Logout</a>