
<?php
include "session.php";
include "db.php";

if (isset($_POST['matric'])) {

    $matric = $_POST['matric'];

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit();
?>
