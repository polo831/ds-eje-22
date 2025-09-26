<h1 class="text-h1">Productos</h1>
<a href="<?= BASE_URL ?>/Productos/crear">Agregar nueva</a>
<ul>
<?php foreach ($Productos as $p): ?>
    <li>
        <?= $p->Nombre ?> -
        <?= $p->Precio ?> -
         <?= $p->Stock ?> - 
        <?= $p->Categoria ?> - 
        <?= $p->CodigoBarra ?>
        <a href="<?= BASE_URL ?>/Productos/editar/<?= $p->Id ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/Productos/eliminar/<?= $p->Id ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>
