<?php
    include ("database.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thrift Haven - Login</title>
    <link rel="stylesheet" href="thriftlogin.css">  
</head>
<body>

    <header>
        <h1>Thrift Haven</h1>
    </header>

    <nav>
        <ul>
            <li><a href="thrift.html">Home</a></li>
            <li><a href="thrift2.html">Men</a></li>
            <li><a href="thrift3.html">Women</a></li>
            <li><a href="thrift4.html">Sneakers</a></li>
            <li><a href="thrift5.html">Premium Collection</a></li>
            <li><a href="thriftcart.html">Cart</a></li>
            <li><a href="thrift6.html">Contact</a></li>
            <li><a href="thriftlogin.html" class="active">Login</a></li>
        </ul>
    </nav>

    <main>
        <h2>Login to Your Account</h2>`
        <form action="thriftlogin.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username">

            <label for="password">Password:</label>
            <input type="password" id="password" name="password">

            <input type="submit" value="Login" name="login">
        </form>
        <p>Don't have an account? <a href="thriftregister.php">Register here</a></p>
    </main>

    <footer>
        <p>&copy; 2025 Thrift Haven. All rights reserved.</p>
    </footer>

</body>
</html>

<?php
session_start();
include("config.php"); // make sure this has $conn = mysqli_connect(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get inputs safely
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Validation
    if (empty($username) && empty($password)) {
        echo "Username and password required";
    } elseif (empty($username)) {
        echo "Username required";
    } elseif (empty($password)) {
        echo "Password required";
    } else {
        // Use prepared statement
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Verify password (assuming you used password_hash in register)
            if (password_verify($password, $row["password"])) {
                $_SESSION["username"] = $row["username"];
                header("Location: thrift.html");
                exit();
            } else {
                echo "Invalid password";
            }
        } else {
            echo "No account found with that username";
        }
    }
}
?>
