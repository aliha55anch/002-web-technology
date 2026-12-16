<?php

//Task1
echo "Hello World! \n";

//Task2
$name = "Muhammad Ali Hassan";
$age = 23;

echo "My name is $name and I am $age years old \n";

//Task3
$num1 = 10;
$num2 = 5;

echo "Addition: " . $num1 + $num2 . "\n";
echo "Subtraction: " . $num1 - $num2 . "\n";
echo "Multiplication: " . $num1 * $num2 . "\n";
echo "Division: " . $num1 / $num2 . "\n";

//Task4
$num = 123;
if ($num % 2 == 0) {
    echo "$num is Even";
} else {
    echo "$num is Odd \n";
}

//Task5
$marks = readline("Enter Marks: ");
if ($marks >= 80) {
    echo "Grade: A";
} elseif ($marks >= 60) {
    echo "Grade: B";
} elseif ($marks >= 40) {
    echo "Grade: C";
} else {
    echo "Grade: F \n";
}

//Task6
for ($i = 0; $i <= 10; $i++) {
    echo "$i \n";
}

//Task7
$fruits = array("Apple", "Bannana", "Orange", "Grapes", "Mango");
foreach ($fruits as $x) {
    echo "$x \n";
}

//Task9
function square(int $number)
{
    return $number ** 2;
}
echo square(5);

?>

<!-- Task8 -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HTML form</title>
</head>

<body>
    <form action="Task.php" method="post">
        <label for="name">Name:</label>
        <input type="text" name="name" required>
        <br> <br>
        <label for="email">Email:</label>
        <input type="email" name="email" required>
        <br> <br>
        <button type="submit">Submit</button>
    </form>

    <?php
    //Task8
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email;
    }
    ?>
</body>
</html>

<!-- Task10 -->
 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head>
<body>

    <h2>Login</h2>
    <form action="" method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" required>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === "admin" && $password === "1234") {
            echo "<p>Login Successful</p>";
        } else {
            echo "<p>Invalid Login</p>";
        }
    }
    ?>

</body>
</html>
