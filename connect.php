<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

echo "Database Connected Successfully<br>";

$sql = "INSERT INTO student VALUES (4, 'Neha', 'IT')";

if (mysqli_query($conn, $sql)) {
    echo "Record Inserted Successfully<br>";
}

$result = mysqli_query($conn, "SELECT * FROM student");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['id'] . " ";
    echo $row['name'] . " ";
    echo $row['course'] . "<br>";
}

mysqli_close($conn);
?>