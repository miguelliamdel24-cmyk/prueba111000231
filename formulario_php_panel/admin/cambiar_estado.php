<?php
session_start();
if (!isset($_SESSION['admin'])) exit;
$id = $_POST['id'];
$estado = $_POST['estado'];
$_SESSION['formularios'][$id]['estado'] = $estado;
header("Location: panel.php");
exit;
?>