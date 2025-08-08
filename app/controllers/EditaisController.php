<?php
require_once '../app/models/Edital.php';
require_once '../app/helpers/csrf.php';

class EditaisController {
    private $model;

    public function __construct() {
        $this->model = new Edital();
    }

    public function index() {
        $editais = $this->model->all();
        $viewPath = '../app/views/editais/index.php';
        include '../app/views/layout/main.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validate_csrf($_POST['csrf_token'])) {
                die("Token CSRF inválido!");
            }

            $titulo = trim($_POST['titulo']);
            $descricao = trim($_POST['descricao']);

            if ($this->model->create($titulo, $descricao)) {
                header('Location: index.php?p=editais');
                exit;
            }
        }

        $viewPath = '../app/views/editais/create.php';
        include '../app/views/layout/main.php';
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        $edital = $this->model->find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validate_csrf($_POST['csrf_token'])) {
                die("Token CSRF inválido!");
            }

            $titulo = trim($_POST['titulo']);
            $descricao = trim($_POST['descricao']);

            if ($this->model->update($id, $titulo, $descricao)) {
                header('Location: index.php?p=editais');
                exit;
            }
        }

        $viewPath = '../app/views/editais/edit.php';
        include '../app/views/layout/main.php';
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id && $this->model->delete($id)) {
            header('Location: index.php?p=editais');
            exit;
        }
    }
}
