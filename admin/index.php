<?php
// admin/index.php
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll();

$pageTitle = "Admin Dashboard";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Library Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <a href="../index.php" class="logo">
            <i class="fa-solid fa-book-open"></i> Library Manager 
            <span style="font-size: 0.8rem; background: var(--bg-main); padding: 0.2rem 0.5rem; border-radius: 4px; margin-left: 0.5rem; color: var(--text-muted); font-weight: normal;">Admin</span>
        </a>
        <nav class="nav-links">
            <a href="../index.php" target="_blank"><i class="fa-solid fa-eye"></i> View Site</a>
            <span style="color: var(--border);">|</span>
            <span style="color: var(--text-muted); font-weight: 500;">Hello, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </nav>
    </div>
</header>

<main class="container">
    <div class="admin-header">
        <div>
            <h2>Manage Books</h2>
            <p class="text-muted">View, add, edit, or delete books in the library.</p>
        </div>
        <a href="add.php" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New Book
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Title</th>
                    <th>Added On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($books) > 0): ?>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <img src="../<?php echo htmlspecialchars($book->image); ?>" alt="Cover" class="table-img" onerror="this.src='https://via.placeholder.com/40x60?text=No+Image';">
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--text-main);"><?php echo htmlspecialchars($book->title); ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo htmlspecialchars($book->description); ?>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($book->created_at)); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="edit.php?id=<?php echo $book->id; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" title="Edit">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>
                                <a href="delete.php?id=<?php echo $book->id; ?>" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;" onclick="return confirm('Are you sure you want to delete this book?');" title="Delete">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                            <i class="fa-solid fa-book" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                            <p>No books found in the library. Add one to get started!</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
