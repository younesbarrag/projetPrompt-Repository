<?php
include '../db3.php'; 

$q = isset($_GET['q']) ? $_GET['q'] : '';
$results = [];

if (!empty($q)) {
    $stmt = $pdo->prepare("SELECT p.*, c.name as cat_name FROM prompts p 
                            JOIN categories c ON p.category_id = c.id 
                            WHERE p.title LIKE ? OR p.content LIKE ?");
    $stmt->execute(["%$q%", "%q%"]);
    $results = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <title>Search Results</title>
</head>
<body class="bg-light p-4">
    <div class="container">
        <div class="d-flex align-items-center mb-4">
            <a href="javascript:history.back()" class="btn btn-outline-secondary me-3">←</a>
            <h2 class="mb-0">Results for: <span class="text-primary">"<?= htmlspecialchars($q) ?>"</span></h2>
        </div>

        <div class="row">
            <?php if (count($results) > 0): ?>
                <?php foreach ($results as $r): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            <div class="card-body">
                                <span class="badge bg-info text-dark mb-2"><?= htmlspecialchars($r['cat_name']) ?></span>
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($r['title']) ?></h5>
                                <p class="card-text text-muted small">
                                    <?= mb_substr(htmlspecialchars($r['content']), 0, 100) ?>...
                                </p>
                                <a href="list.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Read More</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="alert alert-warning d-inline-block px-5">
                        <h4 class="mb-0">No results found! 🔍</h4>
                        <p class="mb-0 mt-2">Try searching for another keyword.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>