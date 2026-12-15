<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['login'])) {
    if ($_POST['username'] == "admin" &&
        $_POST['password'] == "1234") {

        $_SESSION['user'] = "admin";

        setcookie("username", "admin", time() + 3600, "/");

        header("Location: index.php");
        exit();
    } else {
        echo "Invalid Login";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, course)
            VALUES ('$name', '$course')";

    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
</head>
<body>

<?php if (!isset($_SESSION['user'])) { ?>

    <h2>Login</h2>

    <form method="post">
        Username:
        <input type="text" name="username" required>
        <br><br>

        Password:
        <input type="password" name="password" required>
        <br><br>

        <input type="submit" name="login" value="Login">
    </form>

<?php } else { ?>

    <h2>Student Management System</h2>

    <form method="post">
        Name:
        <input type="text" name="name" required>
        <br><br>

        Course:
        <input type="text" name="course" required>
        <br><br>

        <input type="submit" name="add" value="Add Student">
    </form>

    <h3>Student Records</h3>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM students");

    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['id'] . " - ";
        echo htmlspecialchars($row['name']) . " - ";
        echo htmlspecialchars($row['course']) . "<br>";
    }
    ?>

    <br>
    <a href="?logout=1">Logout</a>

<?php } ?>

</body>
</html>