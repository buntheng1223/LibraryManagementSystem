<?php
// admin/edit.php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$error = ''; $success = '';

// Check if id is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$book_id = $_GET['id'];

// Initial fetch
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $book_id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $db_image_path = $book->image;
    
    $image_input = trim($_POST['image']);
    if (!empty($image_input)) {
        $db_image_path = $image_input;
    }

    if(empty($error)) {
        try {
            $updateStmt = $pdo->prepare("UPDATE books SET title = :title, description = :description, image = :image WHERE id = :id");
            $updateStmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':image' => $db_image_path,
                ':id' => $book_id
            ]);
            
            $_SESSION['success'] = "Book updated successfully!";
            header("Location: index.php");
            exit();
        } catch(PDOException $e) {
            $error = "Database ERROR: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <a href="../index.php" class="logo">
            <i class="fa-solid fa-book-open"></i> Library Manager <span style="font-size: 0.8rem; background: var(--bg-main); padding: 0.2rem 0.5rem; border-radius: 4px; margin-left: 0.5rem; color: var(--text-muted); font-weight: normal;">Admin</span>
        </a>
        <nav class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </nav>
    </div>
</header>

<main class="container">
    <div style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 2rem;">
            <h2>Edit Book</h2>
            <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $book_id; ?>" method="post">
            <div class="form-group">
                <label class="form-label" for="title">Book Title</label>
                <input type="text" id="title" name="title" class="form-control" required value="<?php echo htmlspecialchars($book->title); ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Book Description</label>
                <textarea id="description" name="description" class="form-control" rows="6" required><?php echo htmlspecialchars($book->description); ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" style="display: block; margin-bottom: 1rem;">Current Cover</label>
                <img src="../<?php echo htmlspecialchars($book->image); ?>" alt="Current Cover" style="max-width: 150px; border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 1rem;" onerror="this.src='https://via.placeholder.com/150x200?text=Cover';">
                
                <label class="form-label" for="image" style="margin-top: 1rem;">Update Cover Image URL</label>
                <input type="text" id="image" name="image" class="form-control" value="<?php echo htmlspecialchars($book->image); ?>">
                <small class="text-muted">You can update the direct image URL here. Leave unchanged to keep current.</small>
            </div>
            
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem;">
                    <i class="fa-solid fa-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</main>

</body>
</html>
