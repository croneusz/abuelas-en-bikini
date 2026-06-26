<?php

include("config/conexion.php");

$sql="SELECT
l.*,
a.nombre autor,
c.nombre categoria

FROM libros l

INNER JOIN autores a
ON l.autor_id=a.id

INNER JOIN categorias c
ON l.categoria_id=c.id";

$resultado=$conn->query($sql);

?>

<table border="1">

<tr>

<th>ID</th>
<th>Título</th>
<th>Autor</th>
<th>Categoría</th>
<th>Disponibles</th>
<th>Acciones</th>

</tr>

<?php while($fila=$resultado->fetch_assoc()){ ?>

<tr>

<td><?= $fila["id"] ?></td>

<td><?= $fila["titulo"] ?></td>

<td><?= $fila["autor"] ?></td>

<td><?= $fila["categoria"] ?></td>

<td><?= $fila["disponibles"] ?></td>

<td>

<a href="editarLibro.php?id=<?= $fila["id"] ?>">Editar</a>

<a href="eliminarLibro.php?id=<?= $fila["id"] ?>">Eliminar</a>

</td>

</tr>

<?php } ?>

</table>