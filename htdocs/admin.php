<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: admin-login.php");
  exit();
}
?>
<?php
include 'db.php';


// ✅ Handle Clear POST Requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST['clear_enquiry'])) {
    $conn->query("DELETE FROM enquiry");
  }
  if (isset($_POST['clear_admission'])) {
    $conn->query("DELETE FROM admission_form");
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fashion Fusion Dashboard</title>
  <link rel="icon" type="image/png" href="img/favicon/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="adstyle.css" />

</head>
<body>

<div class="header">
  <h1>Fashion Fusion Dashboard</h1>
</div>

<div class="navbar">
  <div class="nav-links">
    <a href="index.html">Home</a>
    <a href="admin-news.php">Add news</a>
    <a href="logout.php" style="float:right; margin-right:20px;">Logout</a>
  </div>
</div>

<!-- ✅ Enquiry Table -->
<div class="card" id="enquiryCard">
  <h2>Enquiry Data</h2>
  <?php
  $enquiry_sql = "SELECT * FROM enquiry ORDER BY id DESC";
  $result1 = $conn->query($enquiry_sql);
  if ($result1->num_rows > 0) {
    echo "<table><tr><th>Name</th><th>Mobile</th><th>Email</th><th>Course</th><th>Message</th></tr>";
    while ($row = $result1->fetch_assoc()) {
      echo "<tr>
              <td>{$row['name']}</td>
              <td>{$row['number']}</td>
              <td>{$row['email']}</td>
              <td>{$row['course']}</td>
              <td>{$row['message']}</td>
            </tr>";
    }
    echo "</table>";
  } else {
    echo "<p>No data found in enquiry table.</p>";
  }
  ?>
  <button onclick="downloadPDF('enquiryCard', 'Enquiry')" class="btn">Download Enquiry PDF</button>

  <!-- ✅ Clear Enquiry -->
  <form method="post" onsubmit="return confirm('Are you sure you want to delete all Enquiry data?');">
    <button type="submit" name="clear_enquiry" class="btn delete-btn">Clear Enquiry Data</button>
  </form>
</div>

<!-- ✅ Admission Table -->
<div class="card" id="admissionCard">
  <h2>Admission Data</h2>
  <?php
  $admission_sql = "SELECT * FROM admission_form ORDER BY id DESC";
  $result2 = $conn->query($admission_sql);
  if ($result2->num_rows > 0) {
    echo "<table><tr><th>Name</th><th>Email</th><th>Mobile</th><th>Address</th><th>City</th><th>Course</th></tr>";
    while ($row = $result2->fetch_assoc()) {
      echo "<tr>
              <td>{$row['name']}</td>
              <td>{$row['email']}</td>
              <td>{$row['mobile']}</td>
              <td>{$row['address']}</td>
              <td>{$row['city']}</td>
              <td>{$row['course']}</td>
            </tr>";
    }
    echo "</table>";
  } else {
    echo "<p>No data found in admission_form table.</p>";
  }
  $conn->close();
  ?>
  <button onclick="downloadPDF('admissionCard', 'Admission')" class="btn">Download Admission PDF</button>

  <!-- ✅ Clear Admission -->
  <form method="post" onsubmit="return confirm('Are you sure you want to delete all Admission data?');">
    <button type="submit" name="clear_admission" class="btn delete-btn">Clear Admission Data</button>
  </form>
</div>

<!-- Scripts for PDF Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
function downloadPDF(sectionId, title) {
  const element = document.getElementById(sectionId);
  const originalOverflow = element.style.overflow;
  const originalHeight = element.style.height;
  element.style.overflow = "visible";
  element.style.height = "auto";

  html2canvas(element, { scale: 2 }).then((canvas) => {
    const imgData = canvas.toDataURL("image/png");
    const pdf = new jspdf.jsPDF("p", "mm", "a4");
    const imgProps = pdf.getImageProperties(imgData);
    const pdfWidth = pdf.internal.pageSize.getWidth();
    const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

    const today = new Date();
    const date = today.toLocaleDateString().replace(/\//g, "-");
    pdf.setFontSize(10);
    pdf.text(`${title} Data - Exported on: ${today.toLocaleDateString()}`, 10, 10);
    pdf.addImage(imgData, "PNG", 10, 20, pdfWidth - 20, pdfHeight);
    pdf.save(`${title}_Data_${date}.pdf`);

    element.style.overflow = originalOverflow;
    element.style.height = originalHeight;
  });
}
</script>

</body>
</html>
