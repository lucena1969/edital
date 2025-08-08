<?php
class EditalTexto {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]);
    }

    public function create($edital_id, $arquivo, $conteudo) {
        $sql = "INSERT INTO edital_textos (edital_id, arquivo, conteudo) VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$edital_id, $arquivo, $conteudo]);
    }

    public function findLatestByEdital($edital_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM edital_textos WHERE edital_id = ? ORDER BY criado_em DESC LIMIT 1");
        $stmt->execute([$edital_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
