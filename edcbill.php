<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDC Electricity Bill Calculator</title>
</head>

<body>
    <?php
    $kwh = 100;
    $total = 0;

    if ($kwh < 0) {
        echo "Invalid kWh value! Usage cannot be negative.";
    } elseif ($kwh <= 50) {
        $totalBill = $kwh * 500;
        echo "Usage: $kwh kWh<br>";
        echo "Total Bill: <b>" . number_format($totalBill) . " Riel</b>";
    } elseif ($kwh <= 100) {
        $tier1 = 50 * 500;
        $tier2 = ($kwh - 50) * 650;
        $totalBill = $tier1 + $tier2;

        echo "Usage: $kwh kWh<br>";
        echo "Tier 1 (0 - 50 kWh): " . number_format($tier1) . " Riel<br>";
        echo "Tier 2 (51 - $kwh kWh): " . number_format($tier2) . " Riel<br>";
        echo "Total Bill: <b>" . number_format($totalBill) . " Riel</b>";
    } else {
        // Tier 1: 100 kWh @ 500, Tier 2: 50 kWh (101-150) @ 700, Tier 3: remaining @ 900
        $total = (100 * 500) + (50 * 700) + (($kwh - 150) * 900);
    }

        echo "Usage: $kwh kWh<br>";
        echo "Tier 1 (0 - 50 kWh): " . number_format($tier1) . " Riel<br>";
        echo "Tier 2 (51 - 100 kWh): " . number_format($tier2) . " Riel<br>";
        echo "Tier 3 (above 100 kWh): " . number_format($tier3) . " Riel<br>";
        echo "Total Bill: <b>" . number_format($totalBill) . " Riel</b>";
    }
    ?>

</body>

</html>