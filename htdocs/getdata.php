<html>
  <head>
    <title> Fashion Fusion </title>
    <body>
    
    <?php

      include 'db.php';



        if ($_SERVER["REQUEST_METHOD"] == "POST") {
           $name = $conn->real_escape_string($_POST['full_name']);
           $email = $conn->real_escape_string($_POST['email']);
           $number = $conn->real_escape_string($_POST['mobile']);
           $course = $conn->real_escape_string($_POST['course']);
           $message = $conn->real_escape_string($_POST['question']);

           $sql = "INSERT INTO enquiry (name, email, number, course, message)
           VALUES ('$name', '$email', '$number', '$course', '$message')";

        if ($conn->query($sql) === TRUE) {
           echo "<script>alert('Enquiry submitted successfully!'); window.location.href='inquiry.php';</script>";
           } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
            }

          $conn->close();
        }
    ?>

    </body>
  </head>
</html>