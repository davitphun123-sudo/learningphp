<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $a = 20;
    $b = 30;
    $c = 10;

    if ($a >= $b && $a >= $c) {
        $largest = $a;
    } elseif ($b >= $a && $b >= $c) {
        $largest = $b;
    } else {
        $largest = $c;
    }

    echo "<br/>The largest is <b>$largest</b>";

    ?>

</body>

</html>