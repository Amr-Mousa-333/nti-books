<?php
require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_title = trim($_POST['title']);
    if (!empty($new_title)) {
        $stmt = $mysqli->prepare("UPDATE books SET title = ? WHERE id = ?");
        $stmt->bind_param("si", $new_title, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}

$stmt = $mysqli->prepare("SELECT title FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($title);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title> uo date book </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
  <h2 class="mb-4"> up date name  </h2>
  <form method="post">
    <div class="mb-3">
      <label class="form-label"up date name</label>
      <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required>
    </div>
    <button type="submit" class="btn btn-success">save </button>
    <a href="index.php" class="btn btn-secondary">back</a>
  </form>
</body>
</html>
