<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <h1>GESTIÓN DE USUARIOS</h1>
    <form action="index.php" method="POST">
        <input type="text" name="nombre" placeholder="Nombre:" required>
        <input type="email" name="email" placeholder="Correo electrónico:" required>
        <button type="submit">Agregar Usuario</button>
    </form>

    <h2>Lista de Usuarios</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
        <?php foreach( $usuarios as $user_tabla){ ?>
        <tr>
            <td> <?php echo $user_tabla["id"]; ?> </td>
            <td> <?php echo $user_tabla["nombre"]; ?> </td>
            <td> <?php echo $user_tabla["email"]; ?> </td>
            <td>
                <a href="index.php?eliminar=<?php echo $user_tabla["id"] ?>">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</body>
</html>