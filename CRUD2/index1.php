<?php
require_once "autoload.php";

$gestor = new Gestor();
//Agregamos 50 productos
for ($i=1;$i<=50;$i++){
    $vehiculo = new Coches($i, "Vehiculo $i", $i*10);
    $gestor->agregar($vehiculo);
}

var_dump($vehiculo);

//Actualizamos 2 productos
$gestor->actualizar(10, "nuevoVehiculo10", 99);
$gestor->actualizar(20, "nuevoVehiculo20", 99);

//Eliminamos 2 productos
$gestor->eliminar(30);
$gestor->eliminar(40);

//Listamos
$productos = $gestor->listar();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP con POO y Arrays</title>
</head>
<body>

<!-- LISTADO -->
<h2>Listado de Productos</h2>

<?php if (empty($vehiculo)): ?>
    <p>No hay productos aún.</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
    </tr>

    <?php foreach ($productos as $p): ?>
    <tr>
        <td><?= $p->getId() ?></td>
        <td><?= $p->getMarca() ?></td>
        <td><?= $p->getModelo() ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>

</body>
</html>
