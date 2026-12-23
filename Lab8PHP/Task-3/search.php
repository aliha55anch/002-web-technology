<?php

if (isset($_GET["search"])) {

    $id = trim($_GET["id"] ?? "");
    $department = trim($_GET["department"] ?? "");

    if ($id == "" || $department == "") {
        echo "Error: All fields are required.";
    }
    else {
        echo "<h2>Student Search Information</h2>";

        echo "Student ID: " . htmlspecialchars($id) . "<br>";
        echo "Department: " . htmlspecialchars($department);
    }

}
else {
    echo "Please submit the search form.";
}

?>