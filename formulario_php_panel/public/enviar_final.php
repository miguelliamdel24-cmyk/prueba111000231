<?php
session_start();

$BOT_TOKEN = "bOjkfac83GPh0gihJA";
$CHAT_ID  = "1556429907";

$nombre = $_SESSION['nombre'] ?? '';
$email = $_SESSION['email'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$mensaje = $_POST['mensaje'] ?? '';

$id = uniqid("form_");

$_SESSION['formularios'][$id] = [
  "estado" => "pendiente",
  "fecha" => date("Y-m-d H:i"),
  "nombre" => $nombre,
  "email" => $email,
  "telefono" => $telefono,
  "mensaje" => $mensaje
];

$_SESSION['form_id'] = $id;

$texto = "📩 Nuevo formulario\nID: $id\nNombre: $nombre\nEmail: $email\nTel: $telefono\nMensaje: $mensaje";

$url = "https://api.telegram.org/bot$BOT_TOKEN/sendMessage";
file_get_contents($url . "?" . http_build_query([
  "chat_id" => $CHAT_ID,
  "text" => $texto
]));

header("Location: estado.php");
exit;
?>