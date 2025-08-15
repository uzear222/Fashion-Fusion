<?php
session_start();

// Hardcoded credentials (you can also fetch from database if needed)
$adminUsername = 'admin';
$adminPassword = '123456'; // Change this for security

if (isset($_POST['login'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];

  if ($username === $adminUsername && $password === $adminPassword) {
    $_SESSION['admin_logged_in'] = true;
    header("Location: admin-news.php");
    exit();
  } else {
    $error = "Invalid username or password";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- ✅ Important for mobile -->
  <link rel="icon" type="image/png" href="img/favicon/favicon.png">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script&family=Libre+Baskerville&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Libre Baskerville', serif;
      background: linear-gradient(135deg, #fcb1d2, #a18cd1);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .main-heading {
      font-family: 'Dancing Script', cursive;
      font-size: 40px;
      color: #3e2c1c;
      margin-bottom: 30px;
      text-align: center;
      text-shadow: 1px 1px 3px rgba(255, 255, 255, 0.6);
    }

    .login-box {
      background: rgba(255, 255, 255, 0.2);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 360px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .login-box h2 {
      text-align: center;
      font-family: 'Dancing Script', cursive;
      font-size: 26px;
      color: #5e3c2f;
      margin-bottom: 20px;
    }

    input[type=text], input[type=password] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: rgba(255,255,255,0.8);
      font-size: 15px;
      font-family: 'Libre Baskerville', serif;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #7b4397;
      color: white;
      border: none;
      border-radius: 8px;
      font-family: 'Libre Baskerville', serif;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
      margin-top: 10px;
    }

    button:hover {
      background-color: #5e3377;
    }

    .error {
      color: #b84545;
      text-align: center;
      margin-bottom: 10px;
      font-size: 14px;
    }

    @media (max-width: 480px) {
      .main-heading {
        font-size: 28px;
        margin-bottom: 20px;
      }

      .login-box {
        padding: 20px;
      }

      .login-box h2 {
        font-size: 22px;
      }

      input[type=text], input[type=password] {
        padding: 10px;
        font-size: 14px;
      }

      button {
        padding: 10px;
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <h1 class="main-heading">Fashion Fusion Dashboard</h1>
  <div class="login-box">
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      <button type="submit" name="login">Login</button>
    </form>
  </div>
</body>
</html>

