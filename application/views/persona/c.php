<div class="container">
    <h1>Crear persona</h1>
    <form action="<?= base_url() ?>persona/cPost" method="post">
        <label for="id-nombre">Nombre</label>
        <input id="id-nombre" type="text" name="nombre" autofocus="autofocus" required="required" />
        <br />
        <fieldset>
            <legend>País de nacimiento</legend>
            <select name="idPaisNace">
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= $pais->id ?>"><?= $pais->nombre ?></option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>País de residencia</legend>
            <select name="idPaisVive">
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= $pais->id ?>"><?= $pais->nombre ?></option>
                <?php endforeach; ?>
            </select>
        </fieldset>

        <input type="submit" />
    </form>
</div>