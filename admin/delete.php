<?php
// admin/delete.php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $book_id = $_GET['id'];
    
    // Fetch book to find the image path
    $stmt = $pdo->prepare("SELECT image FROM books WHERE id = :id");
    $stmt->execute([':id' => $book_id]);
    $book = $stmt->fetch();
    
    if ($book) {
        // Delete the image file
        $file_path = '../' . $book->image;
        if(file_exists($file_path) && is_file($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $delStmt = $pdo->prepare("DELETE FROM books WHERE id = :id");
        $delStmt->execute([':id' => $book_id]);
        
        $_SESSION['success'] = "Book deleted successfully.";
    }
}

header("Location: index.php");
exit();
?>
