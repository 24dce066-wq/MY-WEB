<?php
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $marks = $_POST['marks'];

    $sql = "INSERT INTO students (name, email, course, marks)
            VALUES ('$name', '$email', '$course', '$marks')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: view_students.php?msg=added");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Student</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }
        main {
            width: 400px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        label { display: block; margin-top: 10px; }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        input[type="submit"] {
            width: 100%; padding: 10px;
            margin-top: 20px; border: none;
            background: #28a745; color: white; font-weight: bold;
            border-radius: 5px; cursor: pointer;
        }
        input[type="submit"]:hover { background: #218838; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<main>
    <h2>➕ Add New Student</h2>
    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Course:</label>
        <input type="text" name="course" required>

        <label>Marks:</label>
        <input type="number" name="marks" required>

        <input type="submit" value="Add Student">
    </form>
    <p><a href="view_students.php">← Back to List</a></p>
</main>
</body>
</html>
