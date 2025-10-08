<?php
// Database connection
include ("database.php");

$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars(trim($_POST["name"]));
    $email    = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $username = htmlspecialchars(trim($_POST["username"]));
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username or Email already exists.";
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $username, $hashed_password);

            if ($stmt->execute()) {
                $line = "Name: $name | Email: $email | Username: $username" . PHP_EOL;
file_put_contents("users_data.txt", $line, FILE_APPEND);

                // Redirect to homepage after successful registration
                header("Location: thriftregister.php");
                exit();
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thrift Haven - Register</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin:0; background:#f5f5f5; color:#333; }
        header { background:#222; color:#fff; padding:20px; text-align:center; }
        nav ul { display:flex; justify-content:center; list-style:none; padding:10px; background:#333; margin:0; }
        nav ul li { margin:0 15px; }
        nav ul li a { color:#fff; text-decoration:none; font-weight:600; }
        nav ul li a:hover, nav ul li a.active { color:#ffc107; }
        main { max-width:500px; margin:50px auto; padding:30px; background:white; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align:center; color:#2c3e50; margin-bottom:30px; }
        form { display:flex; flex-direction:column; }
        label { margin-bottom:5px; font-weight:bold; }
        input[type="text"], input[type="email"], input[type="password"] { padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:5px; }
        input[type="submit"] { background:#27ae60; color:white; border:none; padding:10px; border-radius:5px; font-weight:bold; cursor:pointer; }
        input[type="submit"]:hover { background:#1e8449; }
        p { text-align:center; margin-top:20px; }
        a { color:#27ae60; text-decoration:none; font-weight:bold; }
        a:hover { text-decoration:underline; }
        .error { color:red; text-align:center; margin-bottom:15px; }
        footer { background:#222; color:white; text-align:center; padding:20px 0; margin-top:40px; }
    </style>
</head>
<body>

<header>
    <h1>Thrift Haven</h1>
</header>

<nav>
    <ul>
        <li><a href="thrift.html">Home</a></li>
        <li><a href="thrift2.php">Men</a></li>
        <li><a href="thrift3.php">Women</a></li>
        <li><a href="thrift4.php">Sneakers</a></li>
        <li><a href="thrift5.php">Premium Collection</a></li>
        <li><a href="thriftcart.php">Cart</a></li>
        <li><a href="thrift6.php">Contact</a></li>
        <li><a href="thriftlogin.php">Login</a></li>
    </ul>
</nav>

<main>
    <h2>Create a New Account</h2>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>
    <form action="thriftregister.php" method="post">
        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required>

        <input type="submit" value="Register">
    </form>
    <p>Already have an account? <a href="thriftlogin.php">Login here</a></p>
</main>

<footer>
    <p>&copy; 2025 Thrift Haven. All rights reserved.</p>
</footer>

</body>
</html>

