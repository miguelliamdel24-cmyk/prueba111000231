<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
$formularios = $_SESSION['formularios'] ?? [];
?>
<h2>Panel</h2>
<?php foreach ($formularios as $id => $f): ?>
  <div style="border:1px solid #000; margin:5px; padding:5px">
    ID: <?= $id ?><br>
    Estado: <?= $f['estado'] ?><br>
    <form method="POST" action="cambiar_estado.php">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button name="estado" value="error">Marcar error</button>
      <button name="estado" value="ok">Aprobar</button>
    </form>
  </div>
<?php endforeach; ?>
<a href="logout.php">Salir</a>