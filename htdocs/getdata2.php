<?php
include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $mobile = $conn->real_escape_string($_POST['mobile']);
  $address = $conn->real_escape_string($_POST['address']);
  $city = $conn->real_escape_string($_POST['city']);
  $course = $conn->real_escape_string($_POST['course']);
  $agreed_terms = isset($_POST['agreed_terms']) ? 1 : 0;

  $sql = "INSERT INTO admission_form (name, email, mobile, address, city, course, agreed_terms)
          VALUES ('$name', '$email', '$mobile', '$address', '$city', '$course', $agreed_terms)";

  if ($conn->query($sql) === TRUE) {
    header("Location: thankyou.html"); // ✅ Safe redirect
    exit();
  } else {
    echo "Error: " . $conn->error;
  }

  $conn->close();
}
?>
