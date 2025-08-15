<?php
// Smart Database Connection (Local + Live)

if ($_SERVER['HTTP_HOST'] == 'localhost') {
    // ✅ Localhost (XAMPP/WAMP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "fashion_fusion";
} else {
    // ✅ Live Server (ByteHost)
    $host = "sql109.byethost10.com";
    $user = "b10_39532954";
    $pass = "JDXr6!aMugP8$rq";
    $db   = "b10_39532954_fashion_fusion";
}

// Connect to database
$conn = mysqli_connect($host, $user, $pass, $db);

// Error check
if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}
?>
