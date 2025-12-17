<?php
session_start();
$_SESSION['nombre'] = $_POST['nombre'] ?? '';
$_SESSION['email']  = $_POST['email'] ?? '';
header("Location: paso2.html");
exit;
?>