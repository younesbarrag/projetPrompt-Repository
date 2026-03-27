<?php
include '../db3.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No prompt ID provided.");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT p.*, c.name as cat_name, u.username FROM prompts p 
                        JOIN categories c ON p.category_id = c.id 
                        JOIN users u ON p.user_id = u.id 
                        WHERE p.id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    die("Error: Prompt not found in the database.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <title><?= htmlspecialchars($p['title']) ?></title>
</head>
<body class="bg-light p-5">
    <div class="container card shadow-sm p-5 mx-auto" style="max-width: 800px;">
        <span class="badge bg-primary mb-3 w-auto d-inline-block"><?= htmlspecialchars($p['cat_name']) ?></span>
        
        <h1 class="fw-bold mb-4 text-dark"><?= htmlspecialchars($p['title']) ?></h1>
        
        <hr>
        
        <div class="p-4 bg-white border rounded mb-4 shadow-inner" style="white-space: pre-wrap; font-family: 'Courier New', monospace; color: #334155;">
            <?= htmlspecialchars($p['content']) ?>
        </div>
        
        <p class="text-muted small mb-4">
            Created by: <strong><?= htmlspecialchars($p['username']) ?></strong> | Date: <?= $p['created_at'] ?>
        </p>
        
        <div class="d-flex gap-2">
            <a href="javascript:history.back()" class="btn btn-secondary px-4">Go Back</a>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning px-4">Edit</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>