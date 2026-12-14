<?php 

session_start();
session_unset();
session_destroy();

header('Location: ../VISTA/login.html');
exit;
?>