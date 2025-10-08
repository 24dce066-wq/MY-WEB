<?php
include("config.php");
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $marks = $_POST['marks'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course', marks='$marks' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_students.php?msg=updated");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
        }
        main {
            width: 400px; margin: 60px auto;
            background: #fff; padding: 30px;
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
            width: 100%; padding: 10px; margin-top: 20px;
            border: none; background: #007bff; color: white;
            font-weight: bold; border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover { background: #0056b3; }
    </style>
</head>
<body>
<main>
    <h2>✏️ Edit Student</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

        <label>Course:</label>
        <input type="text" name="course" value="<?php echo $row['course']; ?>" required>

        <label>Marks:</label>
        <input type="number" name="marks" value="<?php echo $row['marks']; ?>" required>

        <input type="submit" value="Update Student">
    </form>
    <p><a href="view_students.php">← Back</a></p>
</main>
</body>
</html>
