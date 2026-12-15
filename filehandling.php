<!DOCTYPE html>
<html>
<head>
    <title>PHP File Handling</title>
</head>
<body>

    <h2>File Handling</h2>

    <?php
        $file = fopen("notes.txt", "w");

        fwrite($file, "Welcome to PHP File Handling");

        fclose($file);

        $file = fopen("notes.txt", "r");

        echo fread($file, filesize("notes.txt"));

        fclose($file);
    ?>

</body>
</html>