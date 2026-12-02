<?php R::aliases(['nace' => 'pais']); ?>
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

        <input type="submit" />
    </form>
</div>