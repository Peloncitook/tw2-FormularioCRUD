<?php
require 'users/users.php';

$users = getUsers();

include 'partials/header.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container">
    <p>
        <a class="btn btn-success" href="create.php">
            <i class="fa-solid fa-user-plus"></i> Crear nuevo usuario
        </a>
    </p>

    <table class="table">
        <thead>
        <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Nombre de usuario</th>
            <th>Correo electrónico</th>
            <th>Teléfono</th>
            <th>Sitio web</th>
            <th>Acciones</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td>
                    <?php if (isset($user['extension'])): ?>
                        <img style="width: 60px" src="<?php echo "users/images/${user['id']}.${user['extension']}" ?>" alt="">
                    <?php endif; ?>
                </td>
                <td><?php echo $user['name'] ?></td>
                <td><?php echo $user['username'] ?></td>
                <td><?php echo $user['email'] ?></td>
                <td><?php echo $user['phone'] ?></td>
                <td>
                    <a target="_blank" href="http://<?php echo $user['website'] ?>">
                        <?php echo $user['website'] ?>
                    </a>
                </td>
                <td>
                    <a href="view.php?id=<?php echo $user['id'] ?>" class="btn btn-sm btn-outline-info" title="Ver">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                    <a href="update.php?id=<?php echo $user['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Actualizar">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <form method="POST" action="delete.php" style="display: inline-block;">
                        <input type="hidden" name="id" value="<?php echo $user['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger" title="Eliminar">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach;; ?>
        </tbody>
    </table>
</div>

<?php include 'partials/footer.php' ?>

