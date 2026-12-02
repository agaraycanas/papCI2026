<?php
class Persona extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        $this->load->model('Pais_model');
        $data['paises'] = $this->Pais_model->r();
        frame($this, 'persona/c', $data);
    }

    function cPost()
    {
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $idPaisNace = isset($_POST['idPaisNace']) ? $_POST['idPaisNace'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->c($nombre, $idPaisNace);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/c');
        }
    }

    function r()
    {
        $this->load->model('Persona_model');
        $data['personas'] = $this->Persona_model->r();
        frame($this, 'persona/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->d($id);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }
    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('Persona_model');
        try {
            $this->load->model('Pais_model');
            $data['persona'] = $this->Persona_model->getById($id);
            $data['paises'] = $this->Pais_model->r();
            frame($this, 'persona/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $this->load->model('Persona_model');
        try {
            $this->Persona_model->u($id, $nombre);
            header('Location:' . base_url() . 'persona/r');
        } catch (Exception $e) {
            prg($e->getMessage(), 'persona/u?id=' . $id);
        }
    }

}
?>