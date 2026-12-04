<?php R::aliases(['nace' => 'pais', 'vive' => 'pais']); ?>
<div class="container">
    <button onclick="window.location.href='<?= base_url() . 'persona/c' ?>'" autofocus="autofocus">
        Crear
    </button>
    <h1>Lista de personas</h1>
    <table class="table table-striped">
        <thead>
            <th>Nombre</th>
            <th>País de nacimiento</th>
            <th>País de residencia</th>
            <th>Gustos</th>
            <th>Odios</th>
            <th>Editar</th>
            <th>Borrar</th>
        </thead>
        <tbody>
            <?php foreach ($personas as $persona): ?>
                <tr>
                    <td><?= $persona->nombre ?></td>
                    <td><?= $persona->nace != null ? $persona->nace->nombre : '-' ?></td>
                    <td><?= $persona->vive != null ? $persona->vive->nombre : '-' ?></td>
                    <td>
                        <?php foreach ($persona->ownGustoList as $gusto): ?>
                            <?= $gusto->aficion->nombre . ' ' ?>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <?php foreach ($persona->ownOdioList as $odio): ?>
                            <?= $odio->aficion->nombre . ' ' ?>
                        <?php endforeach; ?>
                    </td>


                    <td>
                        <form id="idFormEditar" action="<?= base_url() ?>persona/u" method="get">
                            <input type="hidden" name="id" value="<?= $persona->id ?>" />
                            <button onclick="document.getElementById('idFormEditar').submit()">
                                <img src="<?= base_url() ?>assets/img/icons/edit.png" height="20" width="20" />
                            </button>
                        </form>
                    </td>
                    <td>
                        <form id="idFormBorrar" action="<?= base_url() ?>persona/dPost" method="post">
                            <input type="hidden" name="id" value="<?= $persona->id ?>" />
                            <button onclick="document.getElementById('idFormBorrar').submit()">
                                <img src="<?= base_url() ?>assets/img/icons/trash.png" height="20" width="20" />
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>