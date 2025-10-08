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
        $sql = "INSERT INTO students (name, enrollment_no, email, contact, department) 
                VALUES ('$name', '$enrollment_no', '$email', '$contact', '$department')";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color: green; font-weight: bold;'>New record created successfully</p>";
        } else {
            echo "<p style='color: red;'>Error: " . $sql . "<br>" . $conn->error."</p>";
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Record Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            padding: 20px;
            color: #333;
        }
        .form-container {
            width: 400px;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        form label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #444;
        }
        form input[type="text"],
        form input[type="number"],
        form input[type="email"],
        form input[type="tel"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
        }
        form input[type="text"]:focus,
        form input[type="number"]:focus,
        form input[type="email"]:focus,
        form input[type="tel"]:focus {
            border-color: #007bff;
        }
        form input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            margin-top: 15px;
            border-radius: 6px;
            cursor: pointer;
        }
        form input[type="submit"]:hover {
            background: #0056b3;
        }
        .table-container {
            width: 90%;
            margin: 40px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #007bff;
            color: white;
        }
        tr:hover {
            background: #f1f1f1;
        }
        .no-records {
            text-align: center;
            color: #888;
            padding: 15px;
        }
    </style>
</head>
<body>
    <h1>Student Record Management</h1>

    <div class="form-container">
        <form method="post" action="">
            <label>Name:</label>
            <input type="text" name="name" required>
            
            <label>Enrollment No:</label>
            <input type="number" name="enrollment_no" required>
            
            <label>Email:</label>
            <input type="email" name="email" required>
            
            <label>Contact:</label>
            <input type="tel" name="contact" required>
            
            <label>Department:</label>
            <input type="text" name="department" required>
            
            <input type="submit" name="submit" value="Submit">
        </form>
    </div>

    <div class="table-container">
        <table>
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
                    echo "<tr>
                            <td>".$row["name"]."</td>
                            <td>".$row["enrollment_no"]."</td>
                            <td>".$row["email"]."</td>
                            <td>".$row["contact"]."</td>
                            <td>".$row["department"]."</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='no-records'>No records found</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
