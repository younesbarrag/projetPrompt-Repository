<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: ../authr/Llogin3.php"); exit; }
include '../db3.php';

$countUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$countPrompts = $pdo->query("SELECT COUNT(*) FROM prompts")->fetchColumn();
$countCats = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$mostActive = $pdo->query("SELECT u.username, COUNT(p.id) as total FROM users u JOIN prompts p ON u.id = p.user_id GROUP BY u.id ORDER BY total DESC LIMIT 1")->fetch();

$prompts = $pdo->query("SELECT p.*, c.name as cat_name, u.username FROM prompts p JOIN categories c ON p.category_id = c.id JOIN users u ON p.user_id = u.id ORDER BY p.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark px-4 mb-4">
        <span class="navbar-brand fw-bold">Admin Panel</span>
        <div>
            <a href="categories.php" class="btn btn-outline-light btn-sm me-2">Categories</a>
            <a href="../authr/logout3.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </nav>
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-3"><div class="stat-card blue"><div class="stat-value"><?= $countUsers ?></div><div class="stat-label">Users</div></div></div>
            <div class="col-md-3"><div class="stat-card green"><div class="stat-value"><?= $countPrompts ?></div><div class="stat-label">Prompts</div></div></div>
            <div class="col-md-3"><div class="stat-card orange"><div class="stat-value"><?= $countCats ?></div><div class="stat-label">Categories</div></div></div>
            <div class="col-md-3"><div class="stat-card purple"><div class="stat-value" style="font-size:1.5rem;"><?= $mostActive['username'] ?? 'None' ?></div><div class="stat-label">Top Contributor (<?= $mostActive['total'] ?? 0 ?>)</div></div></div>
        </div>
        <div class="d-flex justify-content-between mb-3">
            <h4>All Prompts</h4>
            <a href="../prompts/create.php" class="btn btn-success">+ New Prompt</a>
        </div>
        <table class="table shadow-sm">
            <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach($prompts as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($p['cat_name']) ?></span></td>
                    <td><?= htmlspecialchars($p['username']) ?></td>
                    <td>
                        <a href="../prompts/list.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-info text-white">View</a>
                        <a href="../prompts/edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning text-white">Edit</a>
                        <a href="../prompts/delete.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>