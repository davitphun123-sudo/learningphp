<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $html = 300;
    $css = 50;
    $java = 60;
    $python = 4;
    $total = $html + $css + $java + $python;
    $average = $total / 4;
    echo "The total: <b>$total</b><br/>";
    if ($average < 60) {
        $result = "Fail";
    } elseif ($average < 70) {
        $result = "D";
    } elseif ($average < 80) {
        $result = "C";
    } elseif ($average < 90) {
        $result = "B";
    } else {
        $result = "A";
    }
    echo "<br/>The grade: <b>$result</b>";





    ?>

</body>

</html>