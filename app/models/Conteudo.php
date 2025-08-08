<?php
class Conteudo {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function allByEdital($edital_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM conteudos WHERE edital_id = ? ORDER BY disciplina, assunto, subassunto");
        $stmt->execute([$edital_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($edital_id, $disciplina, $assunto, $subassunto) {
        $stmt = $this->pdo->prepare("INSERT INTO conteudos (edital_id, disciplina, assunto, subassunto) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$edital_id, $disciplina, $assunto, $subassunto]);
    }
}
