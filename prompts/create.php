<?php
session_start();
if (file_exists('db3.php')) {
    include 'db3.php';
} else {
    include '../db3.php';
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../authr/Llogin3.php");
    exit;
}

$cats = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category_id = $_POST['category_id'];
    $user_id = $_SESSION['user_id']; 

    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO prompts (title, content, category_id, user_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $category_id, $user_id]);
        
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../admin/dashbord.php");
        } else {
            header("Location: ../projectphpp/dashborddev.php");
        }
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <title>Add New Prompt</title>
</head>
<body class="bg-light p-5">
    <div class="container card shadow-sm p-4 mx-auto" style="max-width: 600px; border-radius: 15px;">
        <h3 class="mb-4 text-primary fw-bold text-center">Add New Prompt</h3>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter prompt title" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php foreach($cats as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Prompt Content</label>
                <textarea name="content" class="form-control" rows="6" placeholder="Write your prompt here..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Save Prompt</button>
            <a href="javascript:history.back()" class="btn btn-link w-100 text-muted mt-2 text-decoration-none">Cancel</a>
        </form>
    </div>
</body>
</html>