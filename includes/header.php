<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="/LibraryManagemeentSystem/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="header">
    <div class="container nav">
        <a href="/LibraryManagemeentSystem/index.php" class="logo">
            <i class="fa-solid fa-book-open"></i> Library Manager
        </a>
        <nav class="nav-links">
            <a href="/LibraryManagemeentSystem/index.php">Home</a>
            <?php if (isset($_SESSION['admin_id'])): ?>
                <a href="/LibraryManagemeentSystem/admin/index.php">Dashboard</a>
                <a href="/LibraryManagemeentSystem/admin/logout.php" class="btn btn-secondary">Logout</a>
            <?php else: ?>
                <a href="/LibraryManagemeentSystem/admin/login.php" class="btn btn-primary" style="color: white;">Admin Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
