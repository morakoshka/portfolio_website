<?php
namespace App\Controllers;

use App\Models\Image;
use PDO;

class UploadController
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function uploadImage()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                return ['error' => 'Error in upload'];
            }

            $file = $_FILES['image'];
            if ($file['size'] > 5 * 1024 * 1024) {
                return ['error' => 'File too large.'];
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])) {
                return ['error' => 'Invalid file type.'];
            }

            $name = basename($file['name']);
            $data = file_get_contents($file['tmp_name']);
            $stmt = $this->pdo->prepare("INSERT INTO images (name, mime, data) VALUES (?, ?, ?)");
            $stmt->bindParam(1, $name);
            $stmt->bindParam(2, $mime);
            $stmt->bindParam(3, $data, PDO::PARAM_LOB);
            $stmt->execute();

            return ['success' => true];
        }

        return ['error' => 'Invalid request method.'];
    }
}
?>