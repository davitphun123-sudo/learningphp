<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Math Calculator</title>
</head>

<body>
    <?php
    $num1 = 20;
    $num2 = 5;
    $operator = "/";

    if ($operator == "+") {
        $result = $num1 + $num2;
        echo "$num1 + $num2 = <b>$result</b>";
    } elseif ($operator == "-") {
        $result = $num1 - $num2;
        echo "$num1 - $num2 = <b>$result</b>";
    } elseif ($operator == "*") {
        $result = $num1 * $num2;
        echo "$num1 * $num2 = <b>$result</b>";
    } elseif ($operator == "/") {
        if ($num2 == 0) {
            echo "Error: Cannot divide by 0!";
        } else {
            $result = $num1 / $num2;
            echo "$num1 / $num2 = <b>$result</b>";
        }
    } else {
        echo "Invalid operator! Please use +, -, *, or /.";
    }
    ?>
</body>

</html>