<?php
$db = new PDO ('sqlite:database.db');

$db->exec("CREATE TABLE IF NOT EXISTS tareas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT,
    descripcion TEXT
    )");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica db sqlite</title>
</head>
<body>
    <h2>Formulario</h2>
    <form method="POST">
    <input type="text" name="nombre" placeholder="Nombre de la tarea" required>
    <br><br>
    <textarea name="descripcion" placeholder="Descripción"></textarea>
    <br><br>
    <button type="submit">Guardar</button>
</form>
</body>
</html>
 <hr>

 <h2>Lista de tareas</h2>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$stmt = $db->prepare("INSERT INTO tareas (nombre, descripcion) VALUES (?, ?)");
$stmt->execute([$_POST['nombre'], $_POST['descripcion']]);
}
?>

<?php
$result = $db->query("SELECT * FROM tareas");
foreach ($result as $row) {
echo "<p><strong>" . $row['nombre'] . "</strong>: " . $row['descripcion'] . "</p>";
}
?>



