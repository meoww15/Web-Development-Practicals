<!DOCTYPE html>
<html>
<head>
    <title>PHP Form</title>
</head>
<body>

    <h2>Student Form</h2>

    <form method="post">
        Name: <input type="text" name="name" required>
        <br><br>

        Email: <input type="email" name="email" required>
        <br><br>

        <input type="submit" name="submit" value="Submit">
    </form>

    <?php
        if (isset($_POST['submit'])) {
            echo "Name: " . htmlspecialchars($_POST['name']) . "<br>";
            echo "Email: " . htmlspecialchars($_POST['email']);
        }
    ?>

</body>
</html>