<?php
include("config.php");

// Delete student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
    header("Location: view_students.php?msg=deleted");
    exit;
}

// Search functionality
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM students WHERE name LIKE '%$search%'";
} else {
    $query = "SELECT * FROM students";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student List</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #eef2f3;
            margin: 0;
        }
        main {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #333; }
        form { text-align: center; margin-bottom: 20px; }
        input[type="text"] {
            padding: 8px; width: 50%;
            border: 1px solid #ccc; border-radius: 5px;
        }
        input[type="submit"] {
            padding: 8px 15px; border: none;
            background: #007bff; color: white;
            border-radius: 5px; cursor: pointer;
        }
        input[type="submit"]:hover { background: #0056b3; }
        table {
            width: 100%; border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd; padding: 10px;
            text-align: center;
        }
        th { background: #007bff; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .actions a {
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }
        .edit { background: #28a745; }
        .delete { background: #dc3545; }
        .add-btn {
            background: #28a745; color: white;
            padding: 10px 15px; border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<main>
    <h2>🎓 Student Management System</h2>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name" value="<?php echo $search; ?>">
        <input type="submit" value="Search">
    </form>

    <p style="text-align:right;">
        <a class="add-btn" href="add_student.php">➕ Add Student</a>
    </p>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th>
            <th>Course</th><th>Marks</th><th>Actions</th>
        </tr>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['course']}</td>
                        <td>{$row['marks']}</td>
                        <td class='actions'>
                            <a href='edit_student.php?id={$row['id']}' class='edit'>Edit</a>
                            <a href='view_students.php?delete={$row['id']}' class='delete' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No Records Found</td></tr>";
        }
        ?>
    </table>
</main>
</body>
</html>
