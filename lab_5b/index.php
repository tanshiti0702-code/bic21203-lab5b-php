
<?php
include "session.php";
include "db.php";

$result = $conn->query("SELECT matric, name, role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Registered Users</h2>

<p>
    Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!
</p>

<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="8">

    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

    <tr>
        <td><?php echo htmlspecialchars($row['matric']); ?></td>

        <td><?php echo htmlspecialchars($row['name']); ?></td>

        <td><?php echo htmlspecialchars($row['role']); ?></td>

        <td>
            <a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">
                Update
            </a>

            |

        <form action="delete.php" method="POST" class="delete-form"
                onsubmit="return confirm('Delete this user?');">

         <input type="hidden" name="matric"
           value="<?php echo htmlspecialchars($row['matric']); ?>">

         <input type="submit" value="Delete">

        </form>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>
