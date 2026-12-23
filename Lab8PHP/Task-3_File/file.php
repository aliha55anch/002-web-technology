<?php

$file = fopen("students.txt", "w");

fwrite($file, "Ali\nAhmed\nUsman");

fclose($file);

$file = fopen("students.txt", "r");

$data = fread($file, filesize("students.txt"));

echo "<h2>Student Names</h2>";

echo nl2br($data);

fclose($file);

?>