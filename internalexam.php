<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Record Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
      width: 350px;
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-weight: bold;
      display: block;
      margin: 10px 0 5px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      transition: 0.3s;
    }

    input:focus, select:focus {
      border-color: #007BFF;
      box-shadow: 0px 0px 5px rgba(0,123,255,0.5);
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #007BFF;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background: #0056b3;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Student Registration</h2>
    <form id="studentForm" action="insert.php" method="POST" onsubmit="return validateForm()">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter full name">

      <label for="enroll">Enrollment No.:</label>
      <input type="text" id="enroll" name="enroll" placeholder="Enter enrollment no.">

      <label for="email">Email:</label>
      <input type="text" id="email" name="email" placeholder="Enter email">

      <label for="contact">Contact:</label>
      <input type="text" id="contact" name="contact" placeholder="10-digit contact no.">

      <label for="dept">Department:</label>
      <select id="dept" name="dept">
        <option value="">Select Department</option>
        <option value="CSE">Computer Science</option>
        <option value="ECE">Electronics</option>
        <option value="ME">Mechanical</option>
        <option value="CE">Civil</option>
      </select>

      <button type="submit">Submit</button>
    </form>
  </div>

  <script>
    function validateForm() {
      let name = document.getElementById("name").value.trim();
      let enroll = document.getElementById("enroll").value.trim();
      let email = document.getElementById("email").value.trim();
      let contact = document.getElementById("contact").value.trim();
      let dept = document.getElementById("dept").value;


      if (name === "" || enroll === "" || email === "" || contact === "" || dept === "") {
        alert("All fields are required!");
        return false;
      }

  
      let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
      if (!email.match(emailPattern)) {
        alert("Please enter a valid email address!");
        return false;
      }

  
      let contactPattern = /^[0-9]{10}$/;
      if (!contact.match(contactPattern)) {
        alert("Contact number must be exactly 10 digits!");
        return false;
      }

      return true; 
    }
  </script>

</body>
</html>

<?php
    $username = "root";
    $password = "";
    $servername = "localhost";
    $dbname = "student_db";
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    if(isset($_POST['submit'])) {
        $name = $_POST['name'];
        $enrollment_no = $_POST['enrollment_no'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $department = $_POST['department'];
        $sql = "INSERT INTO students (name, enrollment_no, email, contact, department) VALUES ('$name', '$enrollment_no', '$email', '$contact', '$department')";
        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    ?>
<!DOCTYPE html>
<html>
<head>
    <title>My PHP Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        div{
           align-content: center;
        }
        </style>
</head>
<body>
    <h1>Student Details</h1>
<div>
    <form method="post" action="onsubmit()">
        Name: <input type="text" name="name" required><br>
        Enrollment No: <input type="number" name="enrollment_no" required><br>
        Email: <input type="email" name="email" required><br>
        Contact: <input type="tel" name="contact" required><br>
        Department: <input type="text" name="department" required><br>
        <input type="submit" value="Submit">
    </form>
    </div>
   
    <table border="1">
        <tr>
            <th>Name</th>
            <th>Enrollment No</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Department</th>
        </tr>
        <?php
        $sql = "SELECT name, enrollment_no, email, contact, department FROM students";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["name"]."</td><td>".$row["enrollment_no"]."</td><td>".$row["email"]."</td><td>".$row["contact"]."</td><td>".$row["department"]."</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        $conn->close();
        ?>

    </table>
</body>
</html>
/*
//sql code for creating database and table
USE student_db;
CREATE TABLE students (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    enrollment_no INT(10) NOT NULL,
    email VARCHAR(50),
    contact VARCHAR(15),
    department VARCHAR(30),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
*/