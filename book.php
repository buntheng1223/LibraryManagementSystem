<?php
// book.php
require_once 'includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$book_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute([':id' => $book_id]);
$book = $stmt->fetch();

if (!$book) {
    header("Location: index.php");
    exit();
}

include 'includes/header.php';
?>

<div style="margin-bottom: 2rem;">
    <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to Catalog</a>
</div>

<div class="book-details">
    <div>
        <img src="<?php echo htmlspecialchars($book->image); ?>" alt="<?php echo htmlspecialchars($book->title); ?>" class="book-details-image" onerror="this.src='https://via.placeholder.com/600x800?text=No+Cover+Image';">
    </div>
    
    <div>
        <div class="book-meta">
            <h1 class="book-meta-title"><?php echo htmlspecialchars($book->title); ?></h1>
            <div style="display: flex; gap: 1rem; color: var(--text-muted); font-size: 0.875rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 1rem;">
                <span><i class="fa-solid fa-calendar-alt"></i> Added <?php echo date('F d, Y', strtotime($book->created_at)); ?></span>
            </div>
        </div>
        
        <div style="font-size: 1.125rem; line-height: 1.8; color: var(--text-main); white-space: pre-wrap;"><?php echo htmlspecialchars($book->description); ?></div>
        
        <?php if (isset($_SESSION['admin_id'])): ?>
            <div style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid var(--border); display: flex; gap: 1rem;">
                <a href="admin/edit.php?id=<?php echo $book->id; ?>" class="btn btn-secondary"><i class="fa-solid fa-pen"></i> Edit Book</a>
                <a href="admin/delete.php?id=<?php echo $book->id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this book?');"><i class="fa-solid fa-trash"></i> Delete</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
