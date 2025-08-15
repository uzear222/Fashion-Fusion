<?php
// Connect to DB
include 'db.php';


$message = "";
$name = $email = $mobile = $address = $city = $course = "";
$agreed_terms = 0;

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
    $message = "Form submitted successfully!";
    // clear form data after submit
    $name = $email = $mobile = $address = $city = $course = "";
    $agreed_terms = 0;
  } else {
    $message = "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html><html lang="en">
<head>
   <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Fusion Designing Class</title>
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="class.css" />
  <link rel="icon" type="image/png" href="img/favicon/favicon.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
 <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
 <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
  
      /* ========== Navbar ========== */
.nav-bar {
  text-align: center;
  padding: 15px 0;
  position: relative;
  z-index: 5;
}

.nav-bar ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  gap: 25px;
}

.nav-bar ul li a {
  text-decoration: none;
  font-size: 18px;
  color: #fff;
  padding: 8px 16px;
  border-radius: 30px;
  transition: all 0.3s ease;
  box-shadow: 0 0 5px rgba(255,255,255,0.2);
}

.nav-bar ul li a:hover {
  background: #4a004fb8;
  box-shadow: 0 0 10px #43064aff, 0 0 20px #4a0c4d88, 0 0 30px #20053466;
  text-shadow: 0 0 5px #fff;
}

/* Hide navbar on screens smaller than 768px (like phones) */
@media (max-width: 767px) {
  .nav-bar {
    display: none;
  }
}


  /* Hide bottom nav by default (only show on small screens) */
.mobile-bottom-nav {
  display: none;
}


.floating-nav {
  position: fixed;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  background: #4a004fb8;
  box-shadow: 0 0 12px rgba(222, 166, 209, 0.1);
  border-radius: 30px;
  display: flex;
  gap: 25px;
  padding: 10px 25px;
  z-index: 999;
  display: none;
}

.floating-nav a {
  text-align: center;
  text-decoration: none;
  color: #edd9e2;
  font-size: 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.floating-nav img {
  width: 22px;
  height: 22px;
  margin-bottom: 5px;
}

@media(max-width: 768px) {
  .floating-nav{
    display: flex;
  }
}

   

    h2 {
      text-align: center;
      color: #f7f5f7ff;
      margin-bottom: 25px;
    }

    
    .checkbox-field{
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      margin-bottom: 20px;
      color: #f7f5f7c5;
    }

    button {
      width: 100%;
      background-color: #6a0dad;
      color: white;
      font-size: 16px;
      padding: 12px;
      border: none;
      border-radius: 25px;
      cursor: pointer;
    }

    button:hover {
      background-color: #e1dde4ff;
    }

    .success {
      background: #d4edda;
      color: #155724;
      padding: 10px 15px;
      border-radius: 6px;
      margin-bottom: 20px;
      text-align: center;
      border: 1px solid #c3e6cb;
    }

    @media (max-width: 600px) {
      .form-box { padding: 20px; }
    }

    .back-button {
  margin-top: 20px;
  padding: 10px 20px;
  font-size: 14px;
  border-radius: 25px;
  background: transparent;
  border: 2px solid #6a0dad;
  color: #6a0dad;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
}

.back-button:hover {
  background: #6a0dad;
  color: rgb(255, 255, 255);
  box-shadow: 0 0 10px #6a0dad, 0 0 20px #6a0dad88, 0 0 30px #6a0dad66;
  text-shadow: 0 0 5px #fff;
}

.site-footer {
  background-color: #4a004f; /* light pink background */
  color: #fff;
  padding: 40px 20px 20px;
  font-family: Arial, sans-serif;
}

.footer-columns {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  margin-bottom: 30px;
}

.footer-col {
  flex: 1 1 30%;
  min-width: 250px;
  margin: 10px;
}

.footer-col h4 {
  margin-bottom: 10px;
  font-size: 18px;
  color: #e5c1d1;
}

.footer-col p {
  margin: 5px 0;
  font-size: 14px;
  line-height: 1.6;
}

.footer-bottom {
  text-align: center;
  font-size: 13px;
  border-top: 1px solid #aaa2a2;
  padding-top: 10px;
  color: #dca0cc;
}
  </style>
</head>
<body>

  <header class="header">
    <!--<div class="location-text">Surat, Gujarat</div>-->
    <div class="header-content">
      <img src="img/logo.png" alt="Logo" class="logo-img" />
      <div class="logo-text">
        <h1 class="main-title">Fashion Fusion</h1>
        <p class="sub-title">Designing Class - Surat</p>
      </div>
    </div>
  </header>  

     <!-- Navigation Bar -->
  <nav class="nav-bar">
    <ul id="nav-links">
      <li><a href="index.html">Home</a></li>
      <li><a href="course.html">Courses</a></li>
      <li><a href="news.php">News</a></li>
      <li><a href="inquiry.php">Enquiry</a></li>
      <li><a href="admition.php">Admission</a></li>
    </ul>
  </nav>


  <div class="wrapper">
    <h2>Admission Form</h2>

    <?php if ($message): ?>
      <div class="success" style="background:#d4edda;color:#155724;padding:10px;border-radius:5px;margin-bottom:20px;border:1px solid #c3e6cb;">
        <?= $message ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="input-field">
        <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        <label>Full Name</label>
      </div>

      <div class="input-field">
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        <label>Email</label>
      </div>

      <div class="input-field">
        <input type="tel" name="mobile" pattern="[0-9]{10}" value="<?= htmlspecialchars($mobile) ?>" required>
        <label>Mobile</label>
      </div>

      <div class="input-field">
        <textarea name="address" required><?= htmlspecialchars($address) ?></textarea>
        <label>Address</label>
      </div>

      <div class="input-field">
        <input type="text" name="city" value="<?= htmlspecialchars($city) ?>" required>
        <label>City</label>
      </div>

      <div class="input-field">
        <select name="course" required>
          <option value="" disabled <?= $course == "" ? "selected" : "" ?>></option>
          <option value="Fashion Designing" <?= $course == "Fashion Designing" ? "selected" : "" ?>>Fashion Designing</option>
          <option value="Basic Stitching" <?= $course == "Basic Stitching" ? "selected" : "" ?>>Basic Stitching</option>
          <option value="Advance Stitching" <?= $course == "Advance Stitching" ? "selected" : "" ?>>Advance Stitching</option>
          <option value="Gift N Hamper Workshop" <?= $course == "Gift N Hamper Workshop" ? "selected" : "" ?>>Gift N Hamper Workshop</option>
          <option value="Crochet Course" <?= $course == "Crochet Course" ? "selected" : "" ?>>Crochet Course</option>
          <option value="Basic Embroidery Workshop" <?= $course == "Basic Embroidery Workshop" ? "selected" : "" ?>>Basic Embroidery Workshop</option>
          <option value="Advance Embroidery Course" <?= $course == "Advance Embroidery Course" ? "selected" : "" ?>>Advance Embroidery Course</option>
        </select>
        <label>Course</label>
      </div>
      

      <div class="checkbox-field">
        <input type="checkbox" name="agreed_terms" value="1" <?= $agreed_terms ? "checked" : "" ?> required>
        <label>I have read and agree to the terms and conditions mentioned above.</label>
      </div>
        <p style="font-size: 14px; color: #4a094ac5; margin-top: 15px; line-height: 1.6;">
  By submitting this form, you agree to follow the guidelines of Fashion Fusion Designing Class:
  <ul style="font-size: 14px; color: #530453c5; margin-left: 20px;">
    <li>Regular attendance is mandatory — students must attend all lectures without fail.</li>
    <li>Fees must be paid between 1st to 5th of every month without delay.</li>
    <li>Students are expected to arrive on time for each class.</li>
    <li>Polite and respectful behavior with staff and peers is required at all times.</li>
    <li>Maintain cleanliness and discipline within the classroom and premises.</li>
    <li>Certificates will be awarded only on successful completion of the course with consistent attendance.</li>
  </ul>
</p>

      <button type="submit">Submit</button>
    </form>

    <a href="index.html" class="back-button">Back to Home</a>
  </div>



        <div class="floating-nav">
  <a href="index.html"><i class="fa-solid fa-house"></i><span>Home</span></a>
  <a href="course.html"><i class="fa-solid fa-graduation-cap"></i><span>Courses</span></a>
  <a href="news.php"><i class="fa-regular fa-newspaper"></i><span>News</span></a>
  <a href="inquiry.php"><i class="fa-solid fa-user-tie"></i><span>Inquiry</span></a>
  <a href="admition.php"><i class="fa-solid fa-pen-clip"></i><span>Admission</span></a>
</div>




  <!-- Footer Section -->
<footer class="site-footer">
  <div class="footer-columns">
    <div class="footer-col">
      <h4>About Us</h4>
      <p>Fashion Fusion has been offering certifide fashion designing cources since 2021, Empowering students with practical skills and creative confidence.</p>
      <p>Managed by AsmaBilal</p>
    </div>
    
    <div class="footer-col">
      <h4>Contact</h4>
      <p>Email: fashionfusion896@gmail.com</p>
      <p>Phone: +91 83067 86923</p>
      <p>Website: www.fashionfusion.com</p>
    </div>
    
    <div class="footer-col">
      <h4>Address</h4>
      <p>74 Green park Society, Morabhagal</p>
      <p>jahangirpura Road Rander, Surat, Gujarat</p>
      <p>India - 395005</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>&copy; 2025 Fashion Fusion Designing Class. All rights reserved.</p>
    <p>Designed by Uzear Saiyed</p>
  </div>
</footer>
</body>
</html>


