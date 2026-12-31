<?php
$price = 200;
$qty = 2;
$total = $price * $qty;
$isMember = true;
$discount = ($total >= 100 && $isMember) ? 15 : 0;
$finalTotal = $total - $discount;
echo "Subtotal : $total USD<br>";
echo "Discount : $discount USD<br>";
echo "Final Total : $finalTotal USD<br>";
var_dump($total == "400");
echo "<br>";
var_dump($total === "400");
