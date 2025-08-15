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

</head>
<style>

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
      <?php
if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<script>alert('Enquiry submitted successfully!');</script>";
}
?>
    <form action="getdata.php" method="POST">
      <h2>Enquiry Form</h2><div class="input-field">
    <input type="text" name="full_name" id="full_name" required />
    <label for="name">Full Name</label>
  </div>

  <div class="input-field">
    <input type="tel" name="mobile" id="mobile" pattern="[0-9]{10}" required />
    <label for="number">Mobile Number</label>
  </div>

  <div class="input-field">
    <input type="email" name="email" id="email" required />
    <label for="email">Email Address</label>
  </div>

  

 <div class="input-field">
  <select id="course" name="course" required>
    <option value="" disabled selected></option>
    <option value="Fashion Designing">Fashion Designing</option>
    <option value="Basic Stitching">Basic Stitching course</option>
    <option value="Advance Stitching">Advance Stitching course</option>
    <option value="Gift N Hamper Workshop">Gift N Hamper Workshop</option>
    <option value="Crochet Course">Crochet Course</option>
    <option value="Basic Embroidery Workshop">Basic Embroidery Workshop</option>
    <option value="Advance Embroidery Course">Advance Embroidery Course</option>
  </select>
  <label for="course">Course</label>
</div>


  <div class="input-field">
    <input type="text" name="question" id="question" />
    <label for="message">Any Question?</label>
  </div>

  <button type="submit" name="submit">Submit</button>

  <div class="register">
    <p><a href="index.html" class="back-button">Back to Home</a></p>
  </div>
</form>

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
  <script>
  // Optional JS: Alert when selection is made
  document.getElementById('course').addEventListener('change', function () {
    console.log("Course selected:", this.value);
    // You can also display a confirmation or hide error
  });
</script>

</body>
</html>