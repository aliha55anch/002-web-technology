<?php

if (isset($_POST["register"])) {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $age = trim($_POST["age"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $cgpa = trim($_POST["cgpa"] ?? "");

    if ($name == "" || $email == "" || $password == "" ||
        $age == "" || $department == "" || $cgpa == "") {

        echo "Error: All fields are required.";

    }
    else {

        echo "<h2>Registration Successful</h2>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Password: ********<br>";
        echo "Age: " . htmlspecialchars($age) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "CGPA: " . htmlspecialchars($cgpa);

    }

}
else {
    echo "Please submit the registration form.";
}

?>