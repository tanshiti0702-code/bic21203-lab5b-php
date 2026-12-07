
<?php
include "session.php";
include "db.php";

if (isset($_GET['matric'])) {
    $matric = $_GET['matric'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE matric = ?"
    );
    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        die("User not found.");
    }
}

if (isset($_POST['update'])) {

    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare(
        "UPDATE users SET name = ?, role = ? WHERE matric = ?"
    );

    $stmt->bind_param("sss", $name, $role, $matric);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Update failed.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Update User</h1>

<form method="POST">

    Matric:
    <input type="text" name="matric"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           readonly>
    <br><br>

    Name:
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br><br>

    Access Level:
    <select name="role" required>
        <option value="student"
            <?php if ($user['role'] == 'student') echo 'selected'; ?>>
            student
        </option>

        <option value="lecturer"
            <?php if ($user['role'] == 'lecturer') echo 'selected'; ?>>
            lecturer
        </option>
    </select>

    <br><br>

    <input type="submit" name="update" value="Update">

    <a href="index.php">Cancel</a>

</form>

</body>
</html>
