<?php
class Image {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($name, $mime, $data) {
        $stmt = $this->pdo->prepare("INSERT INTO images (name, mime, data) VALUES (?, ?, ?)");
        $stmt->execute([$name, $mime, $data]);
        return $this->pdo->lastInsertId();
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT id, name, mime FROM images ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT mime, data, name FROM images WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>