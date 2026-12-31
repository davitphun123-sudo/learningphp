<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Php Break Statment</title>
</head>

<body>
    <h3> Php Break statment</h3>
    <?php
    for ($i = 1; $i <= 10; $i++) {
        if ($i == 5) {
            break;
        }
        echo $i, " ";
    }



    ?>
    <br>
    <h3>Php Nested Statment</h3>
    <?php
    for ($i = 1; $i <= 5; $i++) {
        for ($j = 1; $j <= 5; $j++) {
            echo ("$i *$j<=5; $j++");
        }
        echo "</tr>";
    }
    ?>
    <table style="width: 100%; border-collapse: separate; border-spacing: 12px; font-family: Arial, sans-serif;">
        <h3>Output 16: pyramid pattern</h3>
        <?php
        //pyramid pattern
        //Write a Php scrip t pryramid pattern: 16 exampel
        $n = 5;
        $patterns = [];

        // 1. Right Half Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "1. Right Half Pyramid", "bg" => "#eff6ff", "border" => "#3b82f6", "color" => "#1d4ed8", "out" => $out];

        // 2. Inverted Right Half Pyramid
        $out = "";
        for ($i = $n; $i >= 1; $i--) {
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "2. Inverted Right Half", "bg" => "#ecfdf5", "border" => "#10b981", "color" => "#047857", "out" => $out];

        // 3. Left Half Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= "  ";
            }
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "3. Left Half Pyramid", "bg" => "#f5f3ff", "border" => "#8b5cf6", "color" => "#6d28d9", "out" => $out];

        // 4. Inverted Left Half Pyramid
        $out = "";
        for ($i = $n; $i >= 1; $i--) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= "  ";
            }
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "4. Inverted Left Half", "bg" => "#fffbeb", "border" => "#f59e0b", "color" => "#b45309", "out" => $out];

        // 5. Full Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "5. Full Pyramid", "bg" => "#fff1f2", "border" => "#f43f5e", "color" => "#be123c", "out" => $out];

        // 6. Inverted Full Pyramid
        $out = "";
        for ($i = $n; $i >= 1; $i--) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= $i; $j++) {
                $out .= "* ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "6. Inverted Full Pyramid", "bg" => "#ecfeff", "border" => "#06b6d4", "color" => "#0e7490", "out" => $out];

        // 7. Odd-Star Pyramid (1, 3, 5, 7, 9)
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                $out .= "*";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "7. Odd-Star Pyramid", "bg" => "#eef2ff", "border" => "#6366f1", "color" => "#4338ca", "out" => $out];

        // 8. Hollow Full Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                if ($i == $n || $j == 1 || $j == (2 * $i - 1)) {
                    $out .= "*";
                } else {
                    $out .= " ";
                }
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "8. Hollow Pyramid", "bg" => "#f0fdfa", "border" => "#14b8a6", "color" => "#0f766e", "out" => $out];

        // 9. Diamond Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                $out .= "*";
            }
            $out .= "\n";
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                $out .= "*";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "9. Diamond Pyramid", "bg" => "#fff7ed", "border" => "#f97316", "color" => "#c2410c", "out" => $out];

        // 10. Hourglass Pyramid
        $out = "";
        for ($i = $n; $i >= 1; $i--) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                $out .= "*";
            }
            $out .= "\n";
        }
        for ($i = 2; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= (2 * $i - 1); $j++) {
                $out .= "*";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "10. Hourglass Pattern", "bg" => "#fdf2f8", "border" => "#ec4899", "color" => "#be185d", "out" => $out];

        // 11. Number Half Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $out .= "$j ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "11. Number Half Pyramid", "bg" => "#f0f9ff", "border" => "#0ea5e9", "color" => "#0369a1", "out" => $out];

        // 12. Repeated Row Number Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $out .= "$i ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "12. Same-Number Pyramid", "bg" => "#f7fee7", "border" => "#84cc16", "color" => "#4d7c0f", "out" => $out];

        // 13. Floyd's Triangle
        $out = "";
        $num = 1;
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $out .= "$num ";
                $num++;
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "13. Floyd's Triangle", "bg" => "#faf5ff", "border" => "#a855f7", "color" => "#7e22ce", "out" => $out];

        // 14. Palindrome Number Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($s = 1; $s <= $n - $i; $s++) {
                $out .= " ";
            }
            for ($j = 1; $j <= $i; $j++) {
                $out .= $j;
            }
            for ($j = $i - 1; $j >= 1; $j--) {
                $out .= $j;
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "14. Palindrome Numbers", "bg" => "#f8fafc", "border" => "#475569", "color" => "#1e293b", "out" => $out];

        // 15. Alphabet Pyramid
        $out = "";
        for ($i = 1; $i <= $n; $i++) {
            $ch = chr(64 + $i);
            for ($j = 1; $j <= $i; $j++) {
                $out .= "$ch ";
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "15. Alphabet Pyramid", "bg" => "#fdf4ff", "border" => "#d946ef", "color" => "#a21caf", "out" => $out];

        // 16. Pascal's Triangle
        $out = "";
        for ($i = 0; $i < $n; $i++) {
            for ($s = 1; $s <= $n - $i - 1; $s++) {
                $out .= " ";
            }
            $val = 1;
            for ($j = 0; $j <= $i; $j++) {
                $out .= "$val ";
                $val = intval($val * ($i - $j) / ($j + 1));
            }
            $out .= "\n";
        }
        $patterns[] = ["title" => "16. Pascal's Triangle", "bg" => "#fefce8", "border" => "#eab308", "color" => "#a16207", "out" => $out];

        // Render all 16 pyramids with 16 styles in a 4x4 table grid
        for ($idx = 0; $idx < count($patterns); $idx++) {
            if ($idx % 4 == 0) {
                echo "<tr>";
            }
            $p = $patterns[$idx];
            echo "<td style='vertical-align: top; background: {$p['bg']}; border: 2px solid {$p['border']}; border-radius: 10px; padding: 12px; width: 25%;'>";
            echo "<div style='font-weight: bold; font-size: 14px; color: {$p['color']}; margin-bottom: 8px; border-bottom: 1px solid {$p['border']}; padding-bottom: 4px;'>{$p['title']}</div>";
            echo "<pre style='margin: 0; font-family: Consolas, monospace; font-size: 13px; line-height: 1.35; color: {$p['color']};'>{$p['out']}</pre>";
            echo "</td>";
            if ($idx % 4 == 3) {
                echo "</tr>";
            }
        }
        ?>
    </table>



</body>

</html>