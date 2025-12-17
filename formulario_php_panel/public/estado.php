<?php
session_start();
$id = $_SESSION['form_id'] ?? '';
if (!$id) exit;

$estado = $_SESSION['formularios'][$id]['estado'] ?? 'pendiente';

if ($estado === 'error') {
  echo "<h3>⚠️ Error en los datos</h3>";
  echo "<a href='paso1.html'>Volver al inicio</a>";
} elseif ($estado === 'ok') {
  echo "<h3>✅ Aprobado</h3>";
} else {
  echo "<h3>⏳ En revisión</h3>";
}
?>