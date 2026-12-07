
<?php
include "db.php";

$message = "";

if (isset($_POST['submit'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $conn->prepare(
        "INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $matric, $name, $password, $role);

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed. Matric number may already exist.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Registration Form</h2>

<form method="POST">

    Matric:
    <input type="text" name="matric" maxlength="10" required>
    <br><br>

    Name:
    <input type="text" name="name" maxlength="100" required>
    <br><br>

    Password:
    <input type="password" name="password" required>
    <br><br>

    Role:
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select>
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<p><?php echo htmlspecialchars($message); ?></p>

<a href="login.php">Login here</a>

</body>
</html>
