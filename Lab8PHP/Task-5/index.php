<?php

$conn = null;
require 'db.php';

if (!($conn instanceof mysqli)) {
    die('Database connection is unavailable. Check db.php.');
}

// Insert student

if (isset($_POST["insert"])) {

    $id = $_POST["id"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $department = $_POST["department"];
    $cgpa = $_POST["cgpa"];

    $sql = "INSERT INTO students (id, name, email, department, cgpa)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "isssd",
        $id, $name, $email, $department, $cgpa);

    if (mysqli_stmt_execute($stmt)) {
        echo "Student Added Successfully.<br>";
    }
    else {
        echo "Error: Student could not be added.<br>";
    }

    mysqli_stmt_close($stmt);
}

// Update CGPA

if (isset($_POST["update"])) {

    $id = $_POST["id"];
    $cgpa = $_POST["cgpa"];

    $sql = "UPDATE students SET cgpa = ? WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "di", $cgpa, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "Update query completed.<br>";
    }
    else {
        echo "Error: CGPA could not be updated.<br>";
    }

    mysqli_stmt_close($stmt);
}

// Delete student

if (isset($_POST["delete"])) {

    $id = $_POST["id"];

    $sql = "DELETE FROM students WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "Student Deleted Successfully.<br>";
        }
        else {
            echo "Student not found.<br>";
        }
    }
    else {
        echo "Error: Student could not be deleted.<br>";
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html>
<body>

<h2>Add Student</h2>

<form method="post">

    ID:
    <input type="number" name="id" required>
    <br><br>

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Department:
    <input type="text" name="department" required>
    <br><br>

    CGPA:
    <input type="number" name="cgpa"
           min="0" max="4" step="0.01" required>
    <br><br>

    <input type="submit" name="insert" value="Add Student">

</form>

<hr>

<h2>Update Student CGPA</h2>

<form method="post">

    Student ID:
    <input type="number" name="id" required>
    <br><br>

    New CGPA:
    <input type="number" name="cgpa"
           min="0" max="4" step="0.01" required>
    <br><br>

    <input type="submit" name="update" value="Update">

</form>

<hr>

<h2>Delete Student</h2>

<form method="post">

    Student ID:
    <input type="number" name="id" required>

    <input type="submit" name="delete" value="Delete">

</form>

<hr>

<h2>All Student Records</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>CGPA</th>
    </tr>

    <?php

    $result = mysqli_query($conn, "SELECT * FROM students");

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<tr>";

        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["department"]) . "</td>";
        echo "<td>" . $row["cgpa"] . "</td>";

        echo "</tr>";
    }

    mysqli_close($conn);

    ?>

</table>

</body>
</html>