<?php
session_start();
include '../db3.php';
if ($_SESSION['role'] !== 'admin') 
    { header("Location: ../authr/Llogin3.php"); exit; }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM prompts WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE prompts SET title=?, content=?, category_id=? WHERE id=?");
    $stmt->execute([$_POST['title'], $_POST['content'], $_POST['category_id'], $id]);
    header("Location: ../admin/dashbord.php");
}




?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="bg-light p-5">
    <div class="container card shadow p-4 mx-auto" style="max-width: 600px;">
        <h3 class="mb-4 text-warning fw-bold">Update Prompt</h3>
        <form method="POST">
            <input type="text" name="title" class="form-control mb-3" value="<?= $p['title'] ?>" required>
            <textarea name="content" class="form-control mb-3" rows="6" required><?= $p['content'] ?></textarea>
            <select name="category_id" class="form-select mb-4">
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $c['id'] == $p['category_id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-warning w-100 text-white fw-bold">Update</button>
          
           
        </form>
    </div>
</body>
</html