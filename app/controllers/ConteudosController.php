<?php
require_once '../app/models/Conteudo.php';
require_once '../app/models/Edital.php';
require_once '../app/helpers/csrf.php';

class ConteudosController {
    private $model;

    public function __construct() {
        $this->model = new Conteudo();
    }

    public function index() {
        $edital_id = $_GET['edital_id'] ?? null;
        if (!$edital_id) die("ID do edital é obrigatório.");

        $conteudos = $this->model->allByEdital($edital_id);
        $viewPath = '../app/views/conteudos/index.php';
        include '../app/views/layout/main.php';
    }

    public function create() {
        $edital_id = $_GET['edital_id'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!validate_csrf($_POST['csrf_token'])) die("CSRF inválido.");

            $disciplina = $_POST['disciplina'];
            $assunto = $_POST['assunto'];
            $subassunto = $_POST['subassunto'];

            $this->model->create($edital_id, $disciplina, $assunto, $subassunto);
            header("Location: index.php?p=conteudos&action=index&edital_id=$edital_id");
            exit;
        }

        $viewPath = '../app/views/conteudos/create.php';
        include '../app/views/layout/main.php';
    }
}
