<?php

require_once __DIR__ . '/modelo/persona.php';

$Id = $_GET['id'];

if ($_POST) {
    $Auto = new Auto();
    $Auto->Id = $Id;
    $Auto->Marca = $_POST['Marca'];
    $Auto->Modelo = $_POST['Modelo'];
    $Auto->Version = $_POST['Version'];
    $Auto->Modificar();

    header('Location: index.php');
    exit;
}

$p = new Auto();
$AutoActual = $p->BuscarPorId($Id);

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Editar Auto</title>
</head>

<body>
    <h1>Editar Auto</h1>

    <form method="post">
        <input type="hidden" name="Id" value="<?php echo $AutoActual->Id; ?>">
        <label>Nombre
            <input type="text" name="Marca" value="<?= $AutoActual->Marca ?>">
        </label>
        <label>Apellido
            <input type="text" name="Modelo" value="<?= $PersonaActual->Modelo ?>">
        </label>
        <label>DNI
            <input type="text" name="Auto" value="<?= $PersonaActual->Version ?>">
        </label>
        <button type="submit">Actualizar</button>
    </form>

    <p><a href="index.php">Volver al listado</a></p>
</body>

</html>