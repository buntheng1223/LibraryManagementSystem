<?php
// index.php
require_once 'includes/config.php';

// Fetch all books
$stmt = $pdo->query("SELECT * FROM books ORDER BY created_at DESC");
$books = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="hero">
    <h1>Welcome to the Library</h1>
    <p>Discover our collection of amazing books. Browse through our catalog and find your next great read.</p>
</div>

<?php if (count($books) > 0): ?>
    <div class="books-grid">
        <?php foreach ($books as $book): ?>
            <div class="book-card">
                <a href="book.php?id=<?php echo $book->id; ?>" style="display: block; color: inherit; text-decoration: none; height: 100%; display: flex; flex-direction: column;">
                    <div class="book-image-wrapper">
                        <img src="<?php echo htmlspecialchars($book->image); ?>" alt="<?php echo htmlspecialchars($book->title); ?>" class="book-image" onerror="this.src='https://via.placeholder.com/300x400?text=No+Cover+Image';">
                    </div>
                    <div class="book-content">
                        <h3 class="book-title"><?php echo htmlspecialchars($book->title); ?></h3>
                        <p class="book-desc"><?php echo htmlspecialchars($book->description); ?></p>
                        <div style="margin-top: auto; display: flex; align-items: center; justify-content: space-between; padding-top: 1rem; border-top: 1px solid var(--border);">
                            <span style="font-size: 0.875rem; color: var(--primary); font-weight: 500;">View Details <i class="fa-solid fa-arrow-right" style="margin-left: 0.25rem;"></i></span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div style="text-align: center; padding: 4rem 2rem; background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow);">
        <i class="fa-solid fa-book-open" style="font-size: 4rem; color: var(--border); margin-bottom: 1.5rem;"></i>
        <h2 style="color: var(--text-muted);">Our library is currently empty</h2>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Books will appear here once the admin adds them to the catalog.</p>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
