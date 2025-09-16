<?php
require_once 'auth.php';
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    
    if ($id) {
        // First, get the item to know the file paths
        $stmt = $pdo->prepare("SELECT * FROM research_papers WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        
        if ($item) {
            // Delete the record from database
            $stmt = $pdo->prepare("DELETE FROM research_papers WHERE id = ?");
            if ($stmt->execute([$id])) {
                // Delete the associated files
                if ($item['image_path'] && file_exists($item['image_path'])) {
                    unlink($item['image_path']);
                }
                if ($item['file_path'] && file_exists($item['file_path'])) {
                    unlink($item['file_path']);
                }
                $_SESSION['message'] = "Research paper deleted successfully.";
            } else {
                $_SESSION['message'] = "Error deleting research paper from database.";
            }
        } else {
            $_SESSION['message'] = "Research paper not found.";
        }
    } else {
        $_SESSION['message'] = "Invalid request.";
    }
}

header('Location: upload-research.php');
exit();