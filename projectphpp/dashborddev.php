<?php
session_start();
include '../db3.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../authr/Llogin3.php");
    exit;
}

$my_id = $_SESSION['user_id'];
$my_name = $_SESSION['username'];

$query = "SELECT p.*, c.name as cat_name, u.username 
          FROM prompts p 
          JOIN categories c ON p.category_id = c.id 
          JOIN users u ON p.user_id = u.id 
          ORDER BY p.id DESC";
$prompts = $pdo->query($query)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <title>Developer Dashboard</title>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm px-4 mb-4">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">DevPortal: <?= htmlspecialchars($my_name) ?></span>
            <div class="ms-auto">
                <a href="../authr/logout3.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Explore Prompts</h2>
            <a href="../prompts/create.php" class="btn btn-success shadow-sm">+ Add My Prompt</a>
        </div>

        <form action="../prompts/search.php" method="GET" class="mb-4">
            <div class="input-group shadow-sm">
                <input type="text" name="q" class="form-control border-0" placeholder="Search for prompts or keywords...">
                <button class="btn btn-dark px-4" type="submit">Search</button>
            </div>
        </form>

        <div class="row">
            <?php foreach($prompts as $p): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-info text-dark small"><?= htmlspecialchars($p['cat_name']) ?></span>
                                <small class="text-muted">ID: #<?= $p['id'] ?></small>
                            </div>
                            
                            <h5 class="card-title fw-bold"><?= htmlspecialchars($p['title']) ?></h5>
                            <p class="card-text text-muted small">
                                <?= mb_strimwidth(htmlspecialchars($p['content']), 0, 100, "...") ?>
                            </p>
                            
                            <hr class="my-3">
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <small class="text-secondary">Author: <strong><?= htmlspecialchars($p['username']) ?></strong></small>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                                <a href="../prompts/list.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary px-3">Read More</a>

                                <?php if ($p['user_id'] == $my_id): ?>
                                  
                                    <a href="../prompts/delete.php?id=<?= $p['id'] ?>" 
                                       class="btn btn-sm btn-danger px-3" 
                                       onclick="return confirm('Are you sure you want to delete YOUR prompt?')">Delete</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>