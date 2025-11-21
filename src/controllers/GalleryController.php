<?php
namespace App\Controllers;

use App\Models\Image;
use PDO;

class GalleryController {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function index() {
        $images = $this->getImages();
        include __DIR__ . '/../views/gallery_view.php';
    }

    private function getImages() {
        $stmt = $this->pdo->query("SELECT id, name FROM images ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>