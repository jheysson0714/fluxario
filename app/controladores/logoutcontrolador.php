<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: /fluxario/app/vista/login.php');
exit;
