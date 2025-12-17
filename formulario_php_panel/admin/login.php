<?php
session_start();
$CLAVE = "admin123";

if ($_POST && $_POST['clave'] === $CLAVE) {
  $_SESSION['admin'] = true;
  header("Location: panel.php");
  exit;
}
?>
<form method="POST">
  <input type="password" name="clave" placeholder="Clave admin">
  <button>Entrar</button>
</form>