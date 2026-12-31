<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    echo "hello world";
    ?>
    <HR />
    <?php
    $a = 10;
    $e = 10;
    $sum = $a + $e;
    echo "The sum of $a and $e is<b> $sum</b>";
    ?>
    <HR />
    <?php
    $x = 10; //integer
    $y = 1.00; //float
    $var = "Good luck"; //String
    echo gettype($x), "<br/>"; //output integer
    echo gettype($y), "<br/>"; // output flaot
    echo gettype($var), "<br/>"; //stringoutput
    echo "<hr/>";
    var_dump($x);
    echo "<br/>"; //int output (10)
    var_dump($y);
    echo "<br/>"; //output float (1.00)
    var_dump($var);
    echo "<br/>"; //sring "Good luck (10)"




    ?>


</body>

</html>