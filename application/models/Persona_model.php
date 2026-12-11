<?php
class Persona_model extends CI_Model
{
    public function c($nombre, $idPaisNace, $idPaisVive, $idGustos, $idOdios)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }

        $persona = R::dispense('persona');

        $persona->nombre = $nombre;

        $persona->nace = R::load('pais', $idPaisNace);
        $persona->vive = R::load('pais', $idPaisVive);

        foreach ($idGustos as $idGusto) {
            $gusto = R::dispense('gusto');
            $gusto->aficion = R::load('aficion', $idGusto);
            $gusto->persona = $persona;
            R::store($gusto);
        }

        foreach ($idOdios as $idOdio) {
            $odio = R::dispense('odio');
            $odio->aficion = R::load('aficion', $idOdio);
            $odio->persona = $persona;
            R::store($odio);
        }

        R::store($persona);

    }
    public function r()
    {
        return R::findAll('persona');
    }
    public function d($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        if (R::findOne('persona', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El persona de id $id no existe");
        }
        R::trash('persona', $id);
    }
    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de persona no puede ser nulo");
        }
        if (R::findOne('persona', 'id=:id', [':id' => $id]) == null) {
            throw new Exception("El persona de id $id no existe");
        }
        return R::load('persona', $id);
    }

    public function u($id, $nombre, $idPaisNace, $idPaisVive, $idsGusto, $idsOdio)
    {
        if ($nombre == '') {
            throw new Exception("El nombre de persona no puede estar vacío");
        }
        $persona = R::load('persona', $id);
        if ($persona->id == 0) {
            throw new Exception("El id de persona no existe");
        }

        $persona->nombre = $nombre;
        $persona->nace = R::load('pais', $idPaisNace);
        $persona->vive = R::load('pais', $idPaisVive);

        // Borramos todos los gustos
        foreach ($persona->ownGustoList as $gusto) {
            $gusto->aficion = null;
            $gusto->persona = null;
            R::trash($gusto);
        }

        // Renovamos gustos
        foreach ($idsGusto as $idAficion) {
            $gusto = R::dispense('gusto');
            $gusto->persona = $persona;
            $gusto->aficion = R::load('aficion', $idAficion);
            R::store($gusto);
        }

        // Borramos todos los odios
        foreach ($persona->ownOdioList as $odio) {
            $odio->aficion = null;
            $odio->persona = null;
            R::trash($odio);
        }

        // Renovamos gustos
        foreach ($idsOdio as $idOdio) {
            $odio = R::dispense('odio');
            $odio->persona = $persona;
            $odio->aficion = R::load('aficion', $idOdio);
            R::store($odio);
        }

        R::store($persona);
    }
}
?>