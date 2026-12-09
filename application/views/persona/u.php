<?php
R::aliases(['nace' => 'pais', 'vive' => 'pais']);
function getIds($p, $tipo)
{
    $listaIDS = [];
    if ($tipo == 'gusto') {
        foreach ($p->ownGustoList as $gusto) {
            $listaIDS[] = $gusto->aficion->id;
        }
    } else { //odios
        foreach ($p->ownOdioList as $odio) {
            $listaIDS[] = $odio->aficion->id;
        }

    }
    return $listaIDS;
}
?>
<div class="container">
    <h1>Editar persona</h1>
    <form action="<?= base_url() ?>persona/uPost" method="post">
        <label for="id-nombre">Nombre</label>

        <input type="hidden" name="id" value="<?= $persona->id ?>" />

        <input id="id-nombre" type="text" name="nombre" value="<?= $persona->nombre ?>" autofocus="autofocus"
            required="required" />
        <br />

        <fieldset>
            <legend>País de nacimiento</legend>
            <select name="idPaisNace">
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= $pais->id ?>" <?= ($persona->nace != null && $pais->id == $persona->nace->id) ? 'selected="selected"' : '' ?>>
                        <?= $pais->nombre ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>País de residencia</legend>
            <select name="idPaisVive">
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= $pais->id ?>" <?= ($persona->vive != null && $pais->id == $persona->vive->id) ? 'selected="selected"' : '' ?>>
                        <?= $pais->nombre ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Gustos</legend>
            <?php foreach ($aficiones as $aficion): ?>
                <?php $s = in_array($aficion->id, getIds($persona, 'gusto')) ? 'checked="checked"' : ''; ?>
                <input type="checkbox" id="idg-<?= $aficion->id ?>" name="idGusto[]" value="<?= $aficion->id ?>" <?= $s ?> />
                <label for="idg-<?= $aficion->id ?>"><?= $aficion->nombre ?></label>
            <?php endforeach; ?>
        </fieldset>

        <fieldset>
            <legend>Aversiones</legend>
            <?php foreach ($aficiones as $aficion): ?>
                <?php $s = in_array($aficion->id, getIds($persona, 'odio')) ? 'checked="checked"' : ''; ?>
                <input type="checkbox" id="ido-<?= $aficion->id ?>" name="idOdio[]" value="<?= $aficion->id ?>" <?= $s ?> />
                <label for="ido-<?= $aficion->id ?>"><?= $aficion->nombre ?></label>
            <?php endforeach; ?>
        </fieldset>


        <input type="submit" />
    </form>
</div>