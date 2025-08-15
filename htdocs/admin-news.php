<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin-login.php");
  exit();
}

// ✅ DB Connection added here
include 'db.php';

// Handle Delete
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  $conn->query("DELETE FROM news WHERE id = $id");
  header("Location: admin-news.php?deleted=1");
  exit();
}

// Handle Insert / Update
if (isset($_POST['submit'])) {
  $id = $_POST['id'];
  $title = $_POST['title'];
  $content = $_POST['content'];
  $type = $_POST['type'];
  $imagePath = "";

  // Handle image upload
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
      mkdir($targetDir);
    }
    // Optional: Use unique file name
    $imagePath = $targetDir . uniqid() . '_' . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);
  }

  if (!empty($id)) {
    $sql = "UPDATE news SET 
              title = '$title',
              content = '$content',
              type = '$type',
              updated_at = CURRENT_TIMESTAMP";
    if ($imagePath) {
      $sql .= ", image = '$imagePath'";
    }
    $sql .= " WHERE id = $id";
  } else {
    $sql = "INSERT INTO news (title, image, content, type, created_at)
            VALUES ('$title', '$imagePath', '$content', '$type', NOW())";
  }

  if ($conn->query($sql) === TRUE) {
    header("Location: admin-news.php?success=1");
    exit();
  } else {
    echo "DB Error: " . $conn->error;
  }
}

// Load edit data if needed
$editData = null;
if (isset($_GET['edit'])) {
  $editId = $_GET['edit'];
  $editResult = $conn->query("SELECT * FROM news WHERE id = $editId");
  $editData = $editResult->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - News Management</title>
  <link rel="icon" type="image/png" href="img/favicon/favicon.png">
  <link rel="stylesheet" href="adstyle.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <div class="header">
    <h1>Fashion Fusion Dashboard</h1>
  </div>

  <div class="navbar">
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="admin.php">Form Data</a>
      <a href="logout.php" style="float:right; margin-right:20px;">Logout</a>
    </div>
  </div>

  <h2 style="color: #4b3c5a; text-align:center; margin-top: 30px;">Manage News</h2>

  <!-- ✅ Success Message -->
  <?php if (isset($_GET['success'])): ?>
    <p style="color: green; text-align:center;">News successfully saved!</p>
  <?php endif; ?>
  <?php if (isset($_GET['deleted'])): ?>
    <p style="color: red; text-align:center;">News deleted successfully!</p>
  <?php endif; ?>

  <!-- ADD/UPDATE FORM -->
  <form class="news-form" action="admin-news.php" method="POST" enctype="multipart/form-data">
    
    <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

    <label>Title:</label>
    <input type="text" name="title" value="<?= $editData['title'] ?? '' ?>" required>

    <label>Image (optional):</label>
    <input type="file" name="image">
    <?php if (!empty($editData['image'])): ?>
      <img src="<?= $editData['image'] ?>" width="100">
    <?php endif; ?>

    <label>Content:</label>
    <textarea name="content" rows="5" required><?= $editData['content'] ?? '' ?></textarea>

    <label>Type:</label>
    <select name="type" required>
      <option value="main" <?= (isset($editData['type']) && $editData['type'] == 'main') ? 'selected' : '' ?>>Main</option>
      <option value="short" <?= (isset($editData['type']) && $editData['type'] == 'short') ? 'selected' : '' ?>>Short</option>
      <option value="alt" <?= (isset($editData['type']) && $editData['type'] == 'alt') ? 'selected' : '' ?>>Alt</option>
    </select>

    <button type="submit" name="submit"><?= $editData ? 'Update' : 'Add' ?> News</button>
  </form>

  <!-- DISPLAY ALL NEWS -->
  <div class="news-table">
    <h3 style="text-align:center;">All News</h3>
    <table class="responsive-news-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Title</th>
          <th>Type</th>
          <th>Created</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $result = $conn->query("SELECT * FROM news ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
            <td data-label='ID'>{$row['id']}</td>
            <td data-label='Title'>{$row['title']}</td>
            <td data-label='Type'>{$row['type']}</td>
            <td data-label='Created'>{$row['created_at']}</td>
            <td data-label='Actions'>
              <a href='admin-news.php?edit={$row['id']}'>Edit</a> |
              <a href='admin-news.php?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
            </td>
          </tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>
