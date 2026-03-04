<?php
session_start();
if(!empty($_SESSION ['user']))
{
 print "Thank you for browing our website! " .$_SESSION ['user'];
session_destroy();   
}
exit (" Terminated <a href=sess1.php>Login</a>");
?>
