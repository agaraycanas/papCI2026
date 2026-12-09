<div class="container">
    <button onclick="window.location.href='<?= base_url() . 'aficion/c' ?>'" autofocus="autofocus">
        Crear
    </button>
    <h1>Lista de aficiones</h1>
    <table class="table table-striped">
        <thead>
            <th>Nombre</th>
            <th>Aficionados</th>
            <th>Haters</th>
            <th>Editar</th>
            <th>Borrar</th>
        </thead>
        <tbody>
            <?php foreach ($aficions as $aficion): ?>
                <tr>
                    <td><?= $aficion->nombre ?></td>

                    <td>
                        <?php foreach ($aficion->ownGustoList as $gusto): ?>
                            <?= $gusto->persona->nombre ?>
                        <?php endforeach; ?>
                    </td>

                    <td>
                        <?php foreach ($aficion->ownOdioList as $odio): ?>
                            <?= $odio->persona->nombre ?>
                        <?php endforeach; ?>
                    </td>


                    <td>
                        <form id="idFormEditar" action="<?= base_url() ?>aficion/u" method="get">
                            <input type="hidden" name="id" value="<?= $aficion->id ?>" />
                            <button onclick="document.getElementById('idFormEditar').submit()">
                                <img src="<?= base_url() ?>assets/img/icons/edit.png" height="20" width="20" />
                            </button>
                        </form>
                    </td>
                    <td>
                        <form id="idFormBorrar" action="<?= base_url() ?>aficion/dPost" method="post">
                            <input type="hidden" name="id" value="<?= $aficion->id ?>" />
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