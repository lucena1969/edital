<?php
class Edital {
    private $pdo;

    public function __construct() {
        $this->pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM editais ORDER BY data_criacao DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM editais WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($titulo, $descricao) {
        $stmt = $this->pdo->prepare("INSERT INTO editais (titulo, descricao) VALUES (?, ?)");
        return $stmt->execute([$titulo, $descricao]);
    }

    public function update($id, $titulo, $descricao) {
        $stmt = $this->pdo->prepare("UPDATE editais SET titulo = ?, descricao = ? WHERE id = ?");
        return $stmt->execute([$titulo, $descricao, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM editais WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
