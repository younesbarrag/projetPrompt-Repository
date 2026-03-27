<?php
session_start();
include '../db3.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../authr/Llogin3.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['cat_name'])) {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    try {
        $stmt->execute([$_POST['cat_name']]);
        $success = "Category added successfully!";
    } catch (PDOException $e) {
        $error = "Category already exists!";
    }
}

$cats = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <title>Manage Categories</title>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary px-4 mb-4 shadow">
        <span class="navbar-brand fw-bold">Admin: Categories</span>
        <a href="dashbord.php" class="btn btn-light btn-sm">Back to Dashboard</a>
    </nav>

    <div class="container" style="max-width: 600px;">
        <div class="card shadow-sm p-4 mb-4 border-0">
            <h4 class="fw-bold mb-3">Add New Category</h4>
            
            <?php if(isset($success)): ?> <div class="alert alert-success p-2 small"><?= $success ?></div> <?php endif; ?>
            <?php if(isset($error)): ?> <div class="alert alert-danger p-2 small"><?= $error ?></div> <?php endif; ?>

            <form method="POST" class="d-flex">
                <input type="text" name="cat_name" class="form-control me-2 mb-0" placeholder="e.g. Data Science" required>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div>

        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle mb-0 bg-white">
                <thead class="table-light">
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Category Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cats as $c): ?>
                    <tr>
                        <td><strong>#<?= $c['id'] ?></strong></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($c['name']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>