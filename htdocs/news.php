<?php include 'getdata2.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Fashion Fusion News</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="icon" type="image/png" href="img/favicon/favicon.png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
 <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">
  <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
   * {
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  margin: 0;
  padding: 0;
}

.ff-news-wrapper {
  max-width: 1000px;
  margin: auto;
  padding: 20px;
}

.ff-news-block {
  margin-bottom: 50px;
}

.ff-main, .ff-alt {
  display: flex;
  flex-wrap: wrap;
  background: #f9f9f986;
  border-radius: 10px;
  margin-bottom: 20px;
  padding: 20px;
  gap: 20px;
  overflow: hidden;
}

.ff-main img, .ff-alt img {
  width: 300px;
  max-width: 100%;
  height: auto;
  border-radius: 15px;
  margin: auto;
  display: block;
  padding: 20px;
  border-radius: 25px;
}

.ff-text {
  flex: 1;
  color: #640b68;
  word-wrap: break-word;
  overflow-wrap: break-word;
  max-width: 100%;
}

.ff-short-cards {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  margin-top: 20px;
  padding:20px;
  color: #600c54ff
}

.ff-card {
  flex: 1 1 300px;
  background: #f9f9f986;
  padding: 20px;
  border-radius: 10px;
  word-wrap: break-word;
  overflow-wrap: break-word;
  overflow: hidden;
}

.ff-card h4, .ff-card p,
.ff-text h3, .ff-text p {
  margin: 0 0 10px;
  word-break: break-word;
  overflow-wrap: break-word;
  max-width: 100%;
  font-size: 16px;
}

@media (max-width: 768px) {
  .ff-main, .ff-alt {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .ff-text {
    width: 100%;
    padding: 10px;
  }

  .ff-short-cards {
    flex-direction: column;
    padding: 20px;
  }

  .ff-card {
    flex: 1 1 100%;
  }

  .ff-card h4, .ff-card p {
    font-size: 15px;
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
</head>
<body>

  <!-- Header -->
  <header class="top-header">
    <!--<div class="location-text">Surat, Gujarat</div>-->
  <div class="header-content">
    <img src="img/logo.png" alt="Logo" class="logo-img" />

    <div class="logo-text">
      <h1 class="main-title">Fashion Fusion</h1>
      <p class="sub-title">Designing Class - Surat</p>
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





  <div class="ff-news-wrapper">
    <h1 class="main-title">Breaking News</h1>

    <?php
    $sql = "SELECT * FROM news ORDER BY created_at DESC";
    $result = $conn->query($sql);

    $items = [];
    while ($row = $result->fetch_assoc()) {
      $items[] = $row;
    }

    $used = [];
    $total = count($items);

    while (count($used) < $total) {
      $main = null;
      $shorts = [];
      $alt = null;

      // Get main
      foreach ($items as $i => $item) {
        if (!in_array($i, $used) && $item['type'] === 'main') {
          $main = $item;
          $used[] = $i;
          break;
        }
      }

      // Get up to 3 shorts
      foreach ($items as $i => $item) {
        if (count($shorts) >= 3) break;
        if (!in_array($i, $used) && $item['type'] === 'short') {
          $shorts[] = $item;
          $used[] = $i;
        }
      }

      // Get alt
      foreach ($items as $i => $item) {
        if (!in_array($i, $used) && $item['type'] === 'alt') {
          $alt = $item;
          $used[] = $i;
          break;
        }
      }

      echo "<div class='ff-news-block'>";

      if ($main) {
        echo "<div class='ff-main'>";
        if (!empty($main['image'])) echo "<img src='{$main['image']}' alt='main-news' />";
        echo "<div class='ff-text'><h3>{$main['title']}</h3><p>{$main['content']}</p></div></div>";
      }

      if (!empty($shorts)) {
        echo "<div class='ff-short-cards'>";
        foreach ($shorts as $s) {
          echo "<div class='ff-card'><h4>{$s['title']}</h4><p>{$s['content']}</p></div>";
        }
        echo "</div>";
      }

      if ($alt) {
        echo "<div class='ff-alt'>";
        echo "<div class='ff-text'><h3>{$alt['title']}</h3><p>{$alt['content']}</p></div>";
        if (!empty($alt['image'])) echo "<img src='{$alt['image']}' alt='alt-news' />";
        echo "</div>";
      }

      echo "</div>";
    }

    if (empty($items)) {
      echo "<p>No news available.</p>";
    }
    ?>
  </div>
  <hr class="card-divider" />
<section class="about-us-full">
  <div class="about-us-inner">
    <h3>About Fashion Fusion Designing Class</h3>
    <p>
      Established in 2021, <strong>Fashion Fusion Designing Class</strong> is a dedicated institute focused on providing quality education in fashion designing. We offer hands-on certificate courses designed to equip students with essential design skills, practical techniques, and creative confidence.
    </p>
    <p>
      Our mission is to create a learning environment where passion meets practice, helping aspiring designers turn their creativity into a meaningful career. At Fashion Fusion, we believe in nurturing talent with care, flexibility, and a personalized approach.
    </p>
  </div>
</section>


  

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

  <div class="floating-nav">
  <a href="index.html"><i class="fa-solid fa-house"></i><span>Home</span></a>
  <a href="course.html"><i class="fa-solid fa-graduation-cap"></i><span>Courses</span></a>
  <a href="news.php"><i class="fa-regular fa-newspaper"></i><span>News</span></a>
  <a href="inquiry.php"><i class="fa-solid fa-user-tie"></i><span>Inquiry</span></a>
  <a href="admition.php"><i class="fa-solid fa-pen-clip"></i><span>Admission</span></a>
</div>

  <div class="footer-bottom">
    <p>&copy; 2025 Fashion Fusion Designing Class. All rights reserved.</p>
    <p>Designed by Uzear Saiyed</p>
  </div>
</footer>
  <script src="script.js"></script>
  <script>
    function toggleMenu() {
      document.getElementById("nav-links").classList.toggle("show");
    }
  </script>
  <!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

<!-- Swiper JS Library -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
</body>
</html>
