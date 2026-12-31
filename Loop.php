<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Loop Structure</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-6xl mx-auto space-y-6">

        <!-- Header -->
        <header class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl p-6 shadow-lg">
            <h1 class="text-2xl sm:text-3xl font-bold">PHP Loop Structure</h1>
            <p class="text-blue-100 text-sm sm:text-base mt-1">
                Examples of <code>while</code>, <code>do-while</code>, <code>for</code>, sums, factorial, and nested loops.
            </p>
        </header>

        <!-- while & do-while -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                    1. While Loop (1&ndash;20)
                </h2>
                <div class="flex flex-wrap gap-2">
                    <?php
                    $i = 1;
                    while ($i <= 20) {
                        echo "<span class='px-2.5 py-1 bg-blue-50 text-blue-700 rounded-md text-sm font-mono'>$i</span>";
                        $i++;
                    }
                    ?>
                </div>
            </section>

            <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                    2. Do-While Loop (1&ndash;20)
                </h2>
                <div class="flex flex-wrap gap-2">
                    <?php
                    $i = 1;
                    do {
                        echo "<span class='px-2.5 py-1 bg-emerald-50 text-emerald-700 rounded-md text-sm font-mono'>$i</span>";
                        $i++;
                    } while ($i <= 20);
                    ?>
                </div>
            </section>
        </div>

        <!-- for loop variations -->
        <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                3. For Loop Variations
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 mb-2">1 to 20</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <?php
                        for ($i = 1; $i <= 20; $i++) {
                            echo "<span class='px-2 py-0.5 bg-white border border-slate-200 rounded text-xs font-mono'>$i</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 mb-2">Evens (0&ndash;20)</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <?php
                        for ($i = 0; $i <= 20; $i += 2) {
                            echo "<span class='px-2 py-0.5 bg-white border border-slate-200 rounded text-xs font-mono'>$i</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 mb-2">Odds (1&ndash;20)</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <?php
                        for ($i = 1; $i <= 20; $i += 2) {
                            echo "<span class='px-2 py-0.5 bg-white border border-slate-200 rounded text-xs font-mono'>$i</span>";
                        }
                        ?>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <h3 class="text-sm font-semibold text-slate-600 mb-2">Multiples of 5 (5&ndash;50)</h3>
                    <div class="flex flex-wrap gap-1.5">
                        <?php
                        for ($i = 5; $i <= 50; $i += 5) {
                            echo "<span class='px-2 py-0.5 bg-white border border-slate-200 rounded text-xs font-mono'>$i</span>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sums & Factorial -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-4">
                <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2">
                    4. Sums
                </h2>
                <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700 mb-1">Step-by-step Sum (1&ndash;10)</p>
                    <p class="font-mono text-sm sm:text-base text-slate-800">
                        <?php
                        $sum = 0;
                        for ($i = 1; $i <= 10; $i++) {
                            $sum += $i;
                            echo $i . ($i < 10 ? " + " : " = ");
                        }
                        echo "<span class='font-bold text-indigo-700'>$sum</span>";
                        ?>
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-blue-700">Sum of Evens (0&ndash;100)</p>
                        <p class="text-2xl font-bold text-blue-900 mt-1">
                            <?php
                            $evenSum = 0;
                            for ($i = 0; $i <= 100; $i += 2) {
                                $evenSum += $i;
                            }
                            echo number_format($evenSum);
                            ?>
                        </p>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Sum of Odds (1&ndash;100)</p>
                        <p class="text-2xl font-bold text-amber-900 mt-1">
                            <?php
                            $oddSum = 0;
                            for ($i = 1; $i <= 100; $i += 2) {
                                $oddSum += $i;
                            }
                            echo number_format($oddSum);
                            ?>
                        </p>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                        5. Factorial (5!)
                    </h2>
                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 font-mono text-base text-slate-800">
                        <?php
                        $n = 5;
                        $fact = 1;
                        $steps = "";
                        for ($i = $n; $i >= 1; $i--) {
                            $fact *= $i;
                            $steps .= $i . ($i > 1 ? " &times; " : "");
                        }
                        echo "5! = $steps = <span class='font-bold text-purple-700'>$fact</span>";
                        ?>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-4">Computed using a decrementing <code>for</code> loop.</p>
            </section>
        </div>

        <!-- Table of 2 -->
        <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                6. Multiplication Table of 2 (2 &times; 0 to 2 &times; 10)
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full max-w-md mx-auto text-center border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="py-2.5 px-4 font-semibold">Expression</th>
                            <th class="py-2.5 px-4 font-semibold">Result</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 font-mono text-sm">
                        <?php
                        $num = 2;
                        for ($i = 0; $i <= 10; $i++) {
                            $res = $num * $i;
                            echo "<tr class='even:bg-slate-50 hover:bg-blue-50'>";
                            echo "<td class='py-2 px-4 text-slate-700'>$num &times; $i</td>";
                            echo "<td class='py-2 px-4 font-bold text-blue-700'>$res</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Nested-Loop Multiplication Table (2-10) -->
        <section class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 border-b border-slate-200 pb-2 mb-4">
                7. Nested-Loop Multiplication Table (2&ndash;10)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                for ($table = 2; $table <= 10; $table++) {
                    echo "<div class='bg-slate-50 border border-slate-200 rounded-xl p-4 shadow-sm hover:shadow-md transition'>";
                    echo "<h3 class='text-center font-bold text-indigo-700 border-b border-slate-200 pb-2 mb-3'>Table of $table</h3>";
                    echo "<ul class='space-y-1 text-sm font-mono text-slate-700'>";
                    for ($mul = 1; $mul <= 10; $mul++) {
                        $product = $table * $mul;
                        echo "<li class='flex justify-between px-2 py-0.5 rounded hover:bg-white'>";
                        echo "<span>$table &times; $mul</span>";
                        echo "<span class='font-bold text-slate-900'>$product</span>";
                        echo "</li>";
                    }
                    echo "</ul>";
                    echo "</div>";
                }
                ?>
            </div>
        </section>

    </div>
</body>

</html>
