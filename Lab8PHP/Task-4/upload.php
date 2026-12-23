<?php

$name = trim($_POST["name"] ?? "");
$id = trim($_POST["id"] ?? "");
$department = trim($_POST["department"] ?? "");

if ($name == "" || $id == "" || $department == "") {
    die("Error: All student fields are required.");
}

if (!isset($_FILES["image"]) || $_FILES["image"]["error"] != 0) {
    die("Error: Please upload an image successfully.");
}

$fileName = $_FILES["image"]["name"];
$fileSize = $_FILES["image"]["size"];
$tempName = $_FILES["image"]["tmp_name"];
$fileType = $_FILES["image"]["type"];

$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

$imageInfo = getimagesize($tempName);

if ($extension != "jpg" && $extension != "jpeg" && $extension != "png") {

    echo "Error: Only JPG, JPEG and PNG files are allowed.";

}
elseif ($fileSize > 2 * 1024 * 1024) {

    echo "Error: Image size must not exceed 2 MB.";

}
elseif ($imageInfo == false ||
    (($extension == "jpg" || $extension == "jpeg") &&
      $imageInfo["mime"] != "image/jpeg") ||
    ($extension == "png" && $imageInfo["mime"] != "image/png")) {

    echo "Error: Invalid image file.";

}
else {

    $location = "uploads/" . uniqid() . "." . $extension;

    if (move_uploaded_file($tempName, $location)) {

        echo "<h2>Image Uploaded Successfully</h2>";

        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "ID: " . htmlspecialchars($id) . "<br>";
        echo "Department: " . htmlspecialchars($department) . "<br>";
        echo "File Name: " . htmlspecialchars($fileName) . "<br>";
        echo "File Size: " . $fileSize . " bytes<br>";
        echo "Reported File Type: " . htmlspecialchars($fileType) . "<br>";

        echo "<img src='$location' width='150'>";

    }
    else {
        echo "Error: Image upload failed.";
    }
}

?>