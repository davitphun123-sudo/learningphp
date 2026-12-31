<?php
$studentName = "Sokha";
$midterm = 28;       // out of 40
$final = 35;         // out of 60
$attendance = 80;    // percentage (%)

$totalScore = $midterm + $final;
$passed = ($totalScore >= 50 && $attendance >= 75);
$status = $passed ? "PASS" : "FAIL";

echo "Student: $studentName<br>";
echo "Total Score: $totalScore / 100<br>";
echo "Result: $status";
?>
<?php
$itemPrice = 12;
$qty = 2;
$subtotal = $itemPrice * $qty;
$hasCard = true;

$discount = ($subtotal >= 20 && $hasCard) ? 4 : 0;
$final = $subtotal;
$final -= $discount;

$text = "តម្លៃសរុប៖ ";
$text .= $final . " USD";

echo $text . "<br>";
var_dump($final === "20");
?>

