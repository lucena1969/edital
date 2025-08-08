<?php
require_once '../app/models/Edital.php';

class ImportarController {
    public function index() {
        $editais = (new Edital())->all();
        $viewPath = '../app/views/importar/index.php';
        include '../app/views/layout/main.php';
    }

    public function upload() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $edital_id = $_POST['edital_id'] ?? null;

            if (!isset($_FILES['arquivo']) || $_FILES['arquivo']['error'] !== UPLOAD_ERR_OK) {
                die("Erro no envio do arquivo.");
            }

            $extensao = strtolower(pathinfo($_FILES['arquivo']['name'], PATHINFO_EXTENSION));
            if ($extensao !== 'pdf') {
                die("Somente arquivos PDF são permitidos.");
            }

            $nomeArquivo = 'edital_' . $edital_id . '_' . time() . '.pdf';
            $caminhoDestino = '../uploads/' . $nomeArquivo;

            if (!move_uploaded_file($_FILES['arquivo']['tmp_name'], $caminhoDestino)) {
                die("Falha ao mover o arquivo.");
            }

            // Redireciona para o passo 2 (visualização e parsing)
            header("Location: index.php?p=importar&action=preview&edital_id=$edital_id&arquivo=$nomeArquivo");
            exit;
        }
    }
}
