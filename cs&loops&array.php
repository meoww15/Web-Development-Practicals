<!DOCTYPE html>
<html>
<head>
    <title>PHP Concepts</title>
</head>
<body>

    <?php
        $num = 10;

        if ($num % 2 == 0)
            echo "Even Number<br>";
        else
            echo "Odd Number<br>";

        echo "Numbers:<br>";

        for ($i = 1; $i <= 5; $i++) {
            echo $i . "<br>";
        }

        $fruits = array("Apple", "Mango", "Banana");

        foreach ($fruits as $fruit) {
            echo $fruit . "<br>";
        }

        function add($a, $b) {
            return $a + $b;
        }

        echo "Sum = " . add(10, 20);
    ?>

</body>
</html>