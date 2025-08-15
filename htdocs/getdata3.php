<?php
include 'db.php';

// Form se data aaya kya?
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['id'] ?? '';
  $title = $conn->real_escape_string($_POST['title']);
  $content = $conn->real_escape_string($_POST['content']);
  $type = $conn->real_escape_string($_POST['type']);
  $imagePath = "";

  // Image upload
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
      mkdir($targetDir, 0777, true);
    }
    $imagePath = $targetDir . basename($_FILES["image"]["name"]);
    move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath);
  }

  // Update ya Insert
  if (!empty($id)) {
    // Update query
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
    // Insert query
    $sql = "INSERT INTO news (title, image, content, type, created_at)
            VALUES ('$title', '$imagePath', '$content', '$type', NOW())";
  }

  if ($conn->query($sql) === TRUE) {
    header("Location: admin-news.php?success=1");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
}
?>
