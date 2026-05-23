<?php
if ($_POST) {
    require_once 'modelo/persona.php';

    $p = new Auto();
    $p->Marca = $_POST['marca'];
    $p->Modelo = $_POST['modelo'];
    $p->Version = $_POST['version'];
    $p->Agregar();

    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregando persona</title>
</head>

<body>
    <h1>Agregando auto</h1>
    <form method="post">
        Marca
        <input type="text" name="marca">
        Modelo
        <input type="text" name="modelo">
        Version
        <input type="text" name="version">
        <input type="submit" value="Agregar">
    </form>
</body>

</html>