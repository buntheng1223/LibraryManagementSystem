<?php
// admin/add.php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    $image = trim($_POST['image']);
    
    if (empty($image)) {
        $error = "Please provide an image URL.";
    } else {
        $db_image_path = $image;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO books (title, description, image) VALUES (:title, :description, :image)");
            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':image' => $db_image_path
            ]);
            
            $_SESSION['success'] = "Book added successfully!";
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
    <title>Add Book - Admin Dashboard</title>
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
            <h2>Add New Book</h2>
            <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label class="form-label" for="title">Book Title</label>
                <input type="text" id="title" name="title" class="form-control" required value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label" for="description">Book Description</label>
                <textarea id="description" name="description" class="form-control" rows="6" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="image">Cover Image URL</label>
                <input type="text" id="image" name="image" class="form-control" placeholder="https://example.com/cover.jpg" required value="<?php echo isset($_POST['image']) ? htmlspecialchars($_POST['image']) : ''; ?>">
            </div>
            
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; font-size: 1rem;">
                    <i class="fa-solid fa-plus"></i> Add Book to Library
                </button>
            </div>
        </form>
    </div>
</main>


</body>
</html>
