<?php
declare(strict_types=1);

/*
 * PHP Learning Lab: Loop Structures
 * Single-file lesson dashboard (PHP 8+). Copy into htdocs (XAMPP) or www (Laragon).
 *
 * How the code panels work:
 * each example is a real PHP function. The page runs it once to get the output,
 * and reads its own source lines to show the code. So the code and the result
 * always match, without eval().
 */

header('Content-Type: text/html; charset=UTF-8');

/* =========================================================
 * 1. LESSON EXAMPLES (edit the loops here)
 * ========================================================= */

function lesson_while(): void
{
    $i = 0;                  // 1. Initialization
    while ($i <= 10) {       // 2. Condition
        echo $i . " ";
        $i++;                // 3. Increment
    }
}

function lesson_do_while(): void
{
    $i = 0;
    do {
        echo $i . " ";       // Runs before the first check
        $i++;
    } while ($i <= 10);
}

function lesson_for(): void
{
    for ($i = 0; $i <= 10; $i++) {
        echo $i . " ";
    }
}

function lesson_odd(): void
{
    for ($i = 1; $i <= 10; $i++) {
        if ($i % 2 != 0) {   // Remainder is not 0: odd number
            echo $i . " ";
        }
    }
}

function lesson_even(): void
{
    for ($i = 0; $i <= 10; $i += 2) {
        echo $i . " ";
    }
}

function lesson_sum(): void
{
    $sum = 0;                // Accumulator
    for ($i = 1; $i <= 100; $i++) {
        $sum += $i;          // Same as $sum = $sum + $i
    }
    echo $sum;
}

function lesson_factorial(): void
{
    $factorial = 1;          // Start with 1, not 0
    for ($i = 1; $i <= 10; $i++) {
        $factorial *= $i;    // Same as $factorial = $factorial * $i
    }
    echo $factorial;
}

function lesson_table(): void
{
    $number = 2;
    for ($i = 1; $i <= 10; $i++) {
        echo "$number × $i = " . ($number * $i) . "\n";
    }
}

function lesson_break(): void
{
    for ($i = 1; $i <= 10; $i++) {
        if ($i == 5) {
            break;           // Leave the loop completely
        }
        echo $i . " ";
    }
}

function lesson_continue(): void
{
    for ($i = 1; $i <= 10; $i++) {
        if ($i == 5) {
            continue;        // Skip only this round
        }
        echo $i . " ";
    }
}

/* =========================================================
 * 2. PRACTICE CHALLENGE SOLUTIONS
 * ========================================================= */

function solution_1(): void
{
    for ($i = 1; $i <= 50; $i++) {
        echo $i . " ";
    }
}

function solution_2(): void
{
    for ($i = 1; $i <= 100; $i += 2) {
        echo $i . " ";
    }
}

function solution_3(): void
{
    $sum = 0;
    for ($i = 2; $i <= 100; $i += 2) {
        $sum += $i;
    }
    echo $sum;
}

function solution_4(): void
{
    $factorial = 1;
    for ($i = 1; $i <= 5; $i++) {
        $factorial *= $i;
    }
    echo $factorial;
}

function solution_5(): void
{
    for ($i = 1; $i <= 10; $i++) {
        echo "7 × $i = " . (7 * $i) . "\n";
    }
}

/* =========================================================
 * 3. HELPER FUNCTIONS
 * ========================================================= */

/** Escape text before printing it into HTML. */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Run one of our own example functions and return what it echoed. */
function run_example(callable $example): string
{
    ob_start();
    $example();
    return trim((string) ob_get_clean());
}

/** Read the body of a function from this file, for the code panel. */
function source_of(string $functionName): string
{
    static $lines = null;
    $lines ??= file(__FILE__, FILE_IGNORE_NEW_LINES);

    $ref  = new ReflectionFunction($functionName);
    $body = array_slice($lines, $ref->getStartLine() + 1, $ref->getEndLine() - $ref->getStartLine() - 2);
    $body = array_map(fn(string $line): string => preg_replace('/^ {4}/', '', rtrim($line)), $body);

    return "<?php\n" . implode("\n", $body);
}

/** Dark code editor panel. */
function code_panel(string $id, string $code): void
{ ?>
    <div class="overflow-hidden rounded-xl bg-[#0F172A] ring-1 ring-slate-700">
        <div class="flex items-center justify-between gap-2 border-b border-slate-700 px-3 py-2">
            <div class="flex items-center gap-1.5" aria-hidden="true">
                <span class="h-3 w-3 rounded-full bg-red-500"></span>
                <span class="h-3 w-3 rounded-full bg-amber-500"></span>
                <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="rounded bg-indigo-500/20 px-2 py-0.5 font-mono text-xs text-indigo-200">PHP</span>
                <button type="button" class="copy-btn inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs text-slate-200 hover:bg-slate-700" data-copy="<?= e($id) ?>" aria-label="Copy PHP code">
                    <i data-lucide="copy" class="h-3.5 w-3.5"></i> Copy Code
                </button>
            </div>
        </div>
        <pre class="line-numbers language-php" tabindex="0"><code id="<?= e($id) ?>" class="language-php"><?= e($code) ?></code></pre>
    </div>
<?php }

/** Small number badges for a sequence such as "0 1 2 3". */
function number_badges(string $output): void
{ ?>
    <div class="flex flex-wrap gap-1.5">
        <?php foreach (preg_split('/\s+/', $output) as $n): ?>
            <span class="min-w-[2rem] rounded-lg border border-emerald-300 bg-white px-2 py-1 text-center font-mono text-sm text-emerald-800 dark:border-emerald-700 dark:bg-slate-900 dark:text-emerald-300"><?= e($n) ?></span>
        <?php endforeach; ?>
    </div>
<?php }

/** Two-column striped table from lines such as "2 × 1 = 2". */
function times_table(string $output, string $bodyId = ''): void
{ ?>
    <table class="w-full overflow-hidden rounded-lg text-left font-mono text-sm">
        <thead class="bg-emerald-100 text-emerald-900 dark:bg-emerald-900 dark:text-emerald-100">
            <tr><th scope="col" class="px-3 py-1.5">Expression</th><th scope="col" class="px-3 py-1.5 text-right">Result</th></tr>
        </thead>
        <tbody <?= $bodyId !== '' ? 'id="' . e($bodyId) . '"' : '' ?>>
            <?php foreach (explode("\n", $output) as $line): [$left, $right] = explode(' = ', $line); ?>
                <tr class="odd:bg-white even:bg-emerald-50 dark:odd:bg-slate-900 dark:even:bg-slate-800">
                    <td class="px-3 py-1.5"><?= e($left) ?></td><td class="px-3 py-1.5 text-right font-semibold"><?= e($right) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php }

/** Numbers 1-10 showing what break / continue did (based on the real output). */
function control_visual(string $output, string $type): void
{
    $printed = array_map('intval', preg_split('/\s+/', $output));
    $stopAt  = max($printed) + 1; ?>
    <div class="grid grid-cols-5 gap-2">
        <?php for ($n = 1; $n <= 10; $n++):
            $label = '';
            $spoken = 'printed';
            if (in_array($n, $printed, true)) {
                $style = 'border-emerald-500 bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300';
            } elseif ($type === 'break' && $n === $stopAt) {
                $style = 'border-red-500 bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300';
                $label = 'STOP';
                $spoken = 'loop stops here';
            } elseif ($type === 'continue') {
                $style = 'border-amber-500 bg-amber-100 text-amber-800 line-through dark:bg-amber-950 dark:text-amber-300';
                $label = 'SKIP';
                $spoken = 'skipped';
            } else {
                $style = 'border-dashed border-slate-300 text-slate-400 dark:border-slate-700 dark:text-slate-500';
                $spoken = 'never reached';
            } ?>
            <div class="flex h-14 flex-col items-center justify-center rounded-lg border font-mono <?= $style ?>" aria-label="<?= $n ?>: <?= $spoken ?>">
                <span class="text-base font-semibold"><?= $n ?></span>
                <?php if ($label !== ''): ?><span class="text-[10px] font-bold"><?= $label ?></span><?php endif; ?>
            </div>
        <?php endfor; ?>
    </div>
<?php }

/* =========================================================
 * 4. LESSON METADATA
 * ========================================================= */

$lessons = [
    ['id' => 'while', 'fn' => 'lesson_while', 'title' => 'While Loop', 'cat' => 'basic', 'level' => 'Easy', 'icon' => 'repeat', 'color' => 'indigo', 'view' => 'badges',
     'en' => 'A while loop repeats a block as long as its condition is true. First set a start value (initialization), then check the condition, and increase the value inside the loop (increment).',
     'km' => 'while ដំណើរការកូដម្តងហើយម្តងទៀត ដរាបណាលក្ខខណ្ឌនៅតែពិត។ យើងត្រូវកំណត់តម្លៃដំបូង ពិនិត្យលក្ខខណ្ឌ ហើយបង្កើនតម្លៃក្នុងរង្វិលជុំ។',
     'tip' => 'The condition is checked before every round, so the body may run zero times.',
     'syntax' => 'while (condition) { ... }',
     'mistake' => 'Forgetting $i++. The condition stays true and you get an infinite loop.'],

    ['id' => 'dowhile', 'fn' => 'lesson_do_while', 'title' => 'Do While Loop', 'cat' => 'basic', 'level' => 'Easy', 'icon' => 'refresh-cw', 'color' => 'violet', 'view' => 'badges',
     'en' => 'A do-while loop runs the block first and checks the condition afterwards, so it always executes at least once. A while loop checks first and may not run at all.',
     'km' => 'do-while ដំណើរការកូដមុន ទើបពិនិត្យលក្ខខណ្ឌក្រោយ ដូច្នេះវាដំណើរការយ៉ាងតិចមួយដង។ ចំណែក while ពិនិត្យលក្ខខណ្ឌមុន។',
     'tip' => 'Use it when the action must happen once before you can decide to repeat it.',
     'syntax' => 'do { ... } while (condition);',
     'mistake' => 'Leaving out the semicolon after while (condition).'],

    ['id' => 'for', 'fn' => 'lesson_for', 'title' => 'For Loop', 'cat' => 'basic', 'level' => 'Easy', 'icon' => 'rotate-cw', 'color' => 'blue', 'view' => 'badges',
     'en' => 'A for loop puts the initialization, the condition and the update expression on one line. It is best when you know how many times to repeat.',
     'km' => 'for ដាក់តម្លៃដំបូង លក្ខខណ្ឌ និងការកែប្រែតម្លៃ ក្នុងបន្ទាត់តែមួយ។ វាស័ក្តិសមពេលយើងដឹងចំនួនដងដែលត្រូវធ្វើ។',
     'tip' => 'Order: initialize once, then check, run the body, update, and check again.',
     'syntax' => 'for (init; condition; update) { ... }',
     'mistake' => 'Using commas instead of semicolons between the three parts.'],

    ['id' => 'odd', 'fn' => 'lesson_odd', 'title' => 'Odd Numbers', 'cat' => 'pattern', 'level' => 'Easy', 'icon' => 'hash', 'color' => 'orange', 'view' => 'badges',
     'en' => 'The modulus operator % gives the remainder of a division. A number is odd when $i % 2 is not 0. The if statement inside the loop prints only those numbers.',
     'km' => 'សញ្ញា % ផ្តល់សំណល់នៃការចែក។ ចំនួនសេស គឺចំនួនដែលចែកនឹង ២ ហើយនៅសល់សំណល់។ if ក្នុងរង្វិលជុំបង្ហាញតែចំនួនសេស។',
     'tip' => 'You can put any condition inside a loop to choose which values to use.',
     'syntax' => 'if ($i % 2 != 0) { ... }',
     'mistake' => 'Writing = (assign) when you mean == or != (compare).'],

    ['id' => 'even', 'fn' => 'lesson_even', 'title' => 'Even Numbers', 'cat' => 'pattern', 'level' => 'Easy', 'icon' => 'binary', 'color' => 'cyan', 'view' => 'badges',
     'en' => 'Start at 0 and increase by 2 each time. The expression $i += 2 means $i = $i + 2, which produces the even number pattern without an if statement.',
     'km' => 'ចាប់ផ្តើមពី ០ ហើយបូក ២ រាល់ជុំ។ $i += 2 មានន័យដូច $i = $i + 2 ដូច្នេះយើងទទួលបានចំនួនគូ។',
     'tip' => 'Changing the step changes the pattern.',
     'syntax' => '$i += 2',
     'mistake' => 'Writing $i + 2. It calculates a value but does not change $i, so the loop never ends.'],

    ['id' => 'sum', 'fn' => 'lesson_sum', 'title' => 'Sum of Numbers from 1 to 100', 'cat' => 'calc', 'level' => 'Medium', 'icon' => 'sigma', 'color' => 'emerald', 'view' => 'big',
     'en' => 'The variable $sum is an accumulator. It starts at 0, and $sum += $i adds the current number to the total in every round.',
     'km' => '$sum ជាអថេរសម្រាប់ប្រមូលផលបូក។ វាចាប់ផ្តើមពី ០ ហើយ $sum += $i បូកលេខបច្ចុប្បន្នចូលរាល់ជុំ។',
     'tip' => 'Create the accumulator before the loop and print it after the loop.',
     'syntax' => '$sum += $i;',
     'mistake' => 'Putting $sum = 0 inside the loop, which resets the total every time.'],

    ['id' => 'factorial', 'fn' => 'lesson_factorial', 'title' => 'Factorial of 10', 'cat' => 'calc', 'level' => 'Medium', 'icon' => 'calculator', 'color' => 'pink', 'view' => 'big',
     'en' => '10! = 1 × 2 × 3 × ... × 10. The variable $factorial starts at 1 and $factorial *= $i multiplies it by each number.',
     'km' => 'ហ្វាក់តូរីយែលនៃ ១០ គឺគុណលេខពី ១ ដល់ ១០។ $factorial ចាប់ផ្តើមពី ១ ព្រោះបើចាប់ផ្តើមពី ០ លទ្ធផលនឹងស្មើ ០ ជានិច្ច។',
     'tip' => 'Addition starts from 0, but multiplication starts from 1.',
     'syntax' => '$factorial *= $i;',
     'mistake' => 'Starting with $factorial = 0, so every result is 0.'],

    ['id' => 'table', 'fn' => 'lesson_table', 'title' => 'Multiplication Table of 2', 'cat' => 'calc', 'level' => 'Medium', 'icon' => 'table', 'color' => 'amber', 'view' => 'table',
     'en' => 'The number stays the same while $i counts from 1 to 10. Each round multiplies them and prints one row of the table.',
     'km' => 'លេខ ២ នៅដដែល ឯ $i រាប់ពី ១ ដល់ ១០។ រាល់ជុំគុណលេខទាំងពីរ ហើយបង្ហាញមួយជួរ។',
     'tip' => 'Change $number to print another table.',
     'syntax' => '$number * $i',
     'mistake' => 'Forgetting the parentheses around ($number * $i) when joining it with text.'],

    ['id' => 'break', 'fn' => 'lesson_break', 'title' => 'Break Statement', 'cat' => 'control', 'level' => 'Medium', 'icon' => 'octagon-x', 'color' => 'red', 'view' => 'break',
     'en' => 'break stops the entire loop immediately. When $i == 5 the loop ends, so 5 is not printed and 6 to 10 are never reached.',
     'km' => 'break បញ្ឈប់រង្វិលជុំទាំងមូលភ្លាមៗ។ ពេល $i ស្មើ ៥ រង្វិលជុំបញ្ចប់ ហើយលេខ ៦ ដល់ ១០ មិនត្រូវបានដំណើរការទេ។',
     'tip' => 'Use break when you have found what you need.',
     'syntax' => 'break;',
     'mistake' => 'Placing echo before the if, which also prints 5.'],

    ['id' => 'continue', 'fn' => 'lesson_continue', 'title' => 'Continue Statement', 'cat' => 'control', 'level' => 'Medium', 'icon' => 'skip-forward', 'color' => 'teal', 'view' => 'continue',
     'en' => 'continue skips the rest of the current round and moves on to the next one. Only the number 5 is skipped.',
     'km' => 'continue រំលងតែជុំបច្ចុប្បន្ន ហើយបន្តទៅជុំបន្ទាប់។ មានតែលេខ ៥ ប៉ុណ្ណោះដែលត្រូវបានរំលង។',
     'tip' => 'In a for loop, continue still runs the update ($i++).',
     'syntax' => 'continue;',
     'mistake' => 'Using continue in a while loop before $i++, which can cause an infinite loop.'],
];

$categories = ['all' => 'All Examples', 'basic' => 'Basic Loops', 'pattern' => 'Number Patterns', 'calc' => 'Calculations', 'control' => 'Loop Control'];

/* Full class names, so Tailwind can find them */
$tones = [
    'indigo'  => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300',
    'violet'  => 'bg-violet-100 text-violet-700 dark:bg-violet-950 dark:text-violet-300',
    'blue'    => 'bg-blue-100 text-blue-700 dark:bg-blue-950 dark:text-blue-300',
    'orange'  => 'bg-orange-100 text-orange-700 dark:bg-orange-950 dark:text-orange-300',
    'cyan'    => 'bg-cyan-100 text-cyan-700 dark:bg-cyan-950 dark:text-cyan-300',
    'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300',
    'pink'    => 'bg-pink-100 text-pink-700 dark:bg-pink-950 dark:text-pink-300',
    'amber'   => 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300',
    'red'     => 'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300',
    'teal'    => 'bg-teal-100 text-teal-700 dark:bg-teal-950 dark:text-teal-300',
];

$mathCount    = count(array_filter($lessons, fn($l) => in_array($l['cat'], ['pattern', 'calc'], true)));
$controlCount = count(array_filter($lessons, fn($l) => $l['cat'] === 'control'));

$stats = [
    ['repeat',     'Loop Types',         3,               'indigo'],
    ['code',       'Examples',           count($lessons), 'blue'],
    ['calculator', 'Math Examples',      $mathCount,      'emerald'],
    ['git-branch', 'Control Statements', $controlCount,   'orange'],
];

$challenges = [
    ['fn' => 'solution_1', 'level' => 'Easy',   'task' => 'Display numbers from 1 to 50.',                      'hint' => 'Start at 1 and continue while $i <= 50.'],
    ['fn' => 'solution_2', 'level' => 'Easy',   'task' => 'Display odd numbers from 1 to 100.',                 'hint' => 'Start at 1 and add 2 each time.'],
    ['fn' => 'solution_3', 'level' => 'Medium', 'task' => 'Calculate the sum of even numbers from 1 to 100.',   'hint' => 'Use $sum = 0 and step through 2, 4, 6, ...'],
    ['fn' => 'solution_4', 'level' => 'Medium', 'task' => 'Calculate the factorial of 5.',                      'hint' => 'Start with 1 and use *=.'],
    ['fn' => 'solution_5', 'level' => 'Easy',   'task' => 'Generate the multiplication table of 7.',            'hint' => 'Loop $i from 1 to 10 and print 7 * $i.'],
];

$btn  = 'inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium hover:bg-slate-100 dark:border-slate-700 dark:hover:bg-slate-800';
$card = 'rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900';
$head = 'text-slate-900 dark:text-white';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loop Structures | PHP Learning Lab</title>

    <!-- Apply the saved theme before the page is drawn -->
    <script>
        try {
            var t = localStorage.getItem('phplab-theme');
            if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        } catch (err) {}
        window.Prism = { manual: true };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&family=Kantumruy+Pro:wght@400;500&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        if (window.tailwind) {
            tailwind.config = {
                darkMode: 'class',
                theme: { extend: { fontFamily: {
                    sans: ['Inter', 'Kantumruy Pro', 'sans-serif'],
                    mono: ['JetBrains Mono', 'Kantumruy Pro', 'monospace'],
                    khmer: ['Kantumruy Pro', 'sans-serif']
                } } }
            };
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.css">

    <style>
        html { scroll-behavior: smooth; }
        pre[class*="language-"] { margin: 0; background: #0F172A; font-size: 13px; line-height: 1.6; overflow-x: auto; }
        code[class*="language-"], pre[class*="language-"] { font-family: 'JetBrains Mono', monospace; line-height: 1.6; }
        :focus-visible { outline: 3px solid #6366F1; outline-offset: 2px; }
        [hidden] { display: none !important; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition: none !important; animation: none !important; }
        }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans text-[#475569] antialiased dark:bg-slate-950 dark:text-slate-300">

<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:p-2 focus:text-indigo-700">Skip to content</a>

<!-- =================== TOP NAVIGATION =================== -->
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90">
    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8" aria-label="Main">
        <div class="flex items-center gap-2">
            <span class="rounded-lg bg-[#4F46E5] p-2 text-white"><i data-lucide="code" class="h-5 w-5"></i></span>
            <span class="font-bold <?= $head ?>">PHP Learning Lab</span>
            <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">PHP 8+</span>
        </div>
        <div class="flex w-full items-center gap-2 md:w-auto">
            <label class="relative min-w-0 flex-1 md:w-64">
                <span class="sr-only">Search examples</span>
                <i data-lucide="search" class="pointer-events-none absolute left-3 top-2.5 h-4 w-4 text-slate-400"></i>
                <input id="search" type="search" placeholder="Search examples" class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm dark:border-slate-700 dark:bg-slate-800">
            </label>
            <button type="button" id="theme" class="<?= $btn ?>" aria-label="Toggle light and dark mode">
                <i data-lucide="moon" class="h-4 w-4 dark:hidden"></i><i data-lucide="sun" class="hidden h-4 w-4 dark:block"></i>
            </button>
            <button type="button" id="expand-all" class="<?= $btn ?>" aria-label="Expand all cards"><i data-lucide="chevrons-down" class="h-4 w-4"></i><span class="hidden lg:inline">Expand All</span></button>
            <button type="button" id="collapse-all" class="<?= $btn ?>" aria-label="Collapse all cards"><i data-lucide="chevrons-up" class="h-4 w-4"></i><span class="hidden lg:inline">Collapse All</span></button>
        </div>
    </nav>
</header>

<main id="main" class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">

    <!-- =================== HERO =================== -->
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-700 p-6 text-white sm:p-10">
        <div class="relative z-10 max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-100">PHP Programming / Control Structures</p>
            <h1 class="mt-2 text-3xl font-bold sm:text-4xl">Loop Structures</h1>
            <p class="mt-3 text-indigo-50">Master PHP loops through practical examples, source code, and real-time execution results.</p>
            <ul class="mt-5 flex flex-wrap gap-2 text-sm">
                <?php foreach (['Beginner Friendly', count($lessons) . ' Examples', 'PHP Fundamentals', 'Hands-on Practice'] as $badge): ?>
                    <li class="rounded-full bg-white/15 px-3 py-1"><?= e($badge) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="pointer-events-none absolute inset-y-0 right-10 hidden items-center gap-6 font-mono text-5xl text-white/25 md:flex" aria-hidden="true">
            <span>{ }</span><span>++</span><span>%</span>
        </div>
    </section>

    <!-- =================== PROGRESS =================== -->
    <section class="<?= $card ?> p-5" aria-labelledby="progress-title">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 id="progress-title" class="text-lg font-semibold <?= $head ?>">Your Learning Progress</h2>
                <p class="text-sm" aria-live="polite"><span id="done-count">0</span> of <?= count($lessons) ?> examples completed</p>
            </div>
            <div class="flex items-center gap-3">
                <span id="percent" class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">0%</span>
                <button type="button" id="reset" class="<?= $btn ?>"><i data-lucide="rotate-ccw" class="h-4 w-4"></i> Reset Progress</button>
            </div>
        </div>
        <div id="bar" class="mt-3 h-3 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-800" role="progressbar" aria-label="Learning progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
            <div id="bar-fill" class="h-full w-0 rounded-full bg-gradient-to-r from-indigo-500 to-emerald-500 transition-all duration-500"></div>
        </div>
        <p id="celebrate" hidden class="mt-3 rounded-lg bg-emerald-100 p-3 font-semibold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">🎉 Congratulations! You completed every loop example.</p>
    </section>

    <!-- =================== SUMMARY CARDS =================== -->
    <section class="grid grid-cols-4 gap-2 sm:gap-4" aria-label="Summary">
        <?php foreach ($stats as [$icon, $label, $value, $color]): ?>
            <div class="<?= $card ?> flex flex-col items-center gap-2 p-2 text-center transition-shadow hover:shadow-md sm:flex-row sm:p-4 sm:text-left">
                <span class="rounded-xl p-2 sm:p-3 <?= $tones[$color] ?>"><i data-lucide="<?= $icon ?>" class="h-5 w-5"></i></span>
                <div>
                    <p class="text-2xl font-bold <?= $head ?>"><?= $value ?></p>
                    <p class="text-[11px] leading-tight sm:text-sm"><?= e($label) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- =================== FILTERS =================== -->
    <div class="flex flex-wrap gap-2" role="group" aria-label="Filter by category">
        <?php foreach ($categories as $key => $name): ?>
            <button type="button" class="filter rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium aria-pressed:border-indigo-600 aria-pressed:bg-indigo-600 aria-pressed:text-white dark:border-slate-700 dark:bg-slate-900" data-filter="<?= $key ?>" aria-pressed="<?= $key === 'all' ? 'true' : 'false' ?>"><?= e($name) ?></button>
        <?php endforeach; ?>
    </div>

    <p id="empty" hidden class="<?= $card ?> p-10 text-center">No examples match your search. Try another word or choose "All Examples".</p>

    <!-- =================== LESSON CARDS =================== -->
    <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2">
        <?php foreach ($lessons as $index => $l):
            $number = $index + 1;
            $output = run_example($l['fn']); // each example runs exactly once
            $searchText = $l['title'] . ' ' . $l['en'] . ' ' . $l['km'];
        ?>
        <article class="lesson <?= $card ?> min-w-0 overflow-hidden transition-all duration-300 hover:shadow-lg" data-id="<?= $l['id'] ?>" data-cat="<?= $l['cat'] ?>" data-search="<?= e($searchText) ?>">

            <!-- A. Header -->
            <header class="flex items-start gap-3 p-4 sm:p-5">
                <span class="rounded-xl p-3 <?= $tones[$l['color']] ?>"><i data-lucide="<?= $l['icon'] ?>" class="h-5 w-5"></i></span>
                <div class="min-w-0 flex-1">
                    <p class="font-mono text-xs font-semibold">LESSON <?= sprintf('%02d', $number) ?></p>
                    <h2 class="text-lg font-semibold <?= $head ?>"><?= e($l['title']) ?></h2>
                    <div class="mt-1 flex flex-wrap gap-1.5 text-xs font-medium">
                        <span class="rounded-full px-2 py-0.5 <?= $tones[$l['color']] ?>"><?= e($categories[$l['cat']]) ?></span>
                        <span class="rounded-full px-2 py-0.5 <?= $l['level'] === 'Easy' ? $tones['emerald'] : $tones['amber'] ?>"><?= $l['level'] ?></span>
                    </div>
                </div>
                <button type="button" class="toggle-card <?= $btn ?> !px-2" aria-expanded="true" aria-controls="body-<?= $l['id'] ?>" aria-label="Expand or collapse <?= e($l['title']) ?>">
                    <i data-lucide="chevron-down" class="h-4 w-4 transition-transform"></i>
                </button>
            </header>

            <div id="body-<?= $l['id'] ?>" class="card-body space-y-4 px-4 pb-4 sm:px-5 sm:pb-5">

                <!-- B. Explanation -->
                <div class="explanation space-y-2 text-sm leading-relaxed">
                    <p><?= e($l['en']) ?></p>
                    <p lang="km" class="font-khmer leading-loose"><?= e($l['km']) ?></p>
                </div>

                <!-- C. Source code -->
                <?php code_panel('code-' . $l['id'], source_of($l['fn'])); ?>

                <!-- D. Output -->
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 dark:border-emerald-900 dark:bg-emerald-950/40">
                    <div class="mb-3 flex items-center gap-2 text-sm font-semibold <?= $head ?>">
                        <i data-lucide="terminal" class="h-4 w-4"></i> Output
                        <span class="h-2 w-2 rounded-full bg-emerald-500" title="Executed successfully"></span>
                    </div>
                    <?php if ($l['view'] === 'badges'): ?>
                        <?php number_badges($output); ?>
                    <?php elseif ($l['view'] === 'big'): ?>
                        <p class="text-center font-mono text-4xl font-semibold text-emerald-700 dark:text-emerald-300"><?= number_format((int) $output) ?></p>
                    <?php elseif ($l['view'] === 'table'): ?>
                        <?php times_table($output); ?>
                    <?php else: ?>
                        <p class="mb-3 font-mono text-sm">Printed: <?= e($output) ?></p>
                        <?php control_visual($output, $l['view']); ?>
                    <?php endif; ?>
                </div>

                <?php if ($l['id'] === 'sum'): ?>
                    <details class="rounded-xl border border-slate-200 p-3 text-sm dark:border-slate-700">
                        <summary class="cursor-pointer font-medium">Calculation breakdown: first 10 rounds</summary>
                        <ol class="mt-2 space-y-1 font-mono">
                            <?php for ($i = 1, $total = 0; $i <= 10; $i++): $before = $total; $total += $i; ?>
                                <li>i = <?= $i ?>: <?= $before ?> + <?= $i ?> = <?= $total ?></li>
                            <?php endfor; ?>
                        </ol>
                    </details>
                <?php endif; ?>

                <?php if ($l['id'] === 'table'): ?>
                    <div class="rounded-xl border border-slate-200 p-3 dark:border-slate-700">
                        <label for="table-number" class="text-sm font-medium">Practice another table (JavaScript preview)</label>
                        <select id="table-number" class="ml-2 rounded-lg border border-slate-200 bg-white px-2 py-1 text-sm dark:border-slate-700 dark:bg-slate-800">
                            <?php for ($n = 1; $n <= 12; $n++): ?>
                                <option value="<?= $n ?>" <?= $n === 2 ? 'selected' : '' ?>><?= $n ?></option>
                            <?php endfor; ?>
                        </select>
                        <div class="mt-3"><?php times_table($output, 'practice-rows'); ?></div>
                    </div>
                <?php endif; ?>

                <!-- E. Key takeaway -->
                <div class="explanation rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm dark:border-amber-900 dark:bg-amber-950/40">
                    <p class="mb-1 flex items-center gap-2 font-semibold <?= $head ?>"><i data-lucide="lightbulb" class="h-4 w-4 text-amber-500"></i> Key Takeaway</p>
                    <p><?= e($l['tip']) ?></p>
                    <p class="mt-2">Syntax: <code class="break-words font-mono text-[13px] font-semibold"><?= e($l['syntax']) ?></code></p>
                    <p class="mt-2"><strong>Common mistake:</strong> <?= e($l['mistake']) ?></p>
                </div>
            </div>

            <!-- F. Footer -->
            <footer class="flex flex-wrap items-center gap-2 border-t border-slate-200 p-4 dark:border-slate-800">
                <button type="button" class="copy-btn <?= $btn ?>" data-copy="code-<?= $l['id'] ?>"><i data-lucide="copy" class="h-4 w-4"></i> Copy Code</button>
                <button type="button" class="toggle-explain <?= $btn ?>" aria-pressed="false">Hide Explanation</button>
                <label class="ml-auto inline-flex cursor-pointer items-center gap-2 text-sm font-medium">
                    <input type="checkbox" class="complete h-4 w-4 accent-emerald-500">
                    <span>Mark as Complete</span>
                </label>
                <p class="status w-full text-right text-xs">Not completed</p>
            </footer>
        </article>
        <?php endforeach; ?>
    </div>

    <!-- =================== COMPARISON =================== -->
    <section class="<?= $card ?> p-5">
        <h2 class="text-xl font-semibold <?= $head ?>">Understanding PHP Loop Structures</h2>
        <div class="mt-4 overflow-x-auto" tabindex="0">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-slate-100 dark:bg-slate-800"><tr>
                    <?php foreach (['Statement', 'Condition Check', 'Minimum Executions', 'Best Use Case', 'Example Syntax'] as $th): ?><th scope="col" class="p-3"><?= $th ?></th><?php endforeach; ?>
                </tr></thead>
                <tbody>
                    <?php foreach ([
                        ['while', 'Before each round', '0', 'Unknown number of repeats', 'while ($i <= 10) { }'],
                        ['do-while', 'After each round', '1', 'Must run at least once', 'do { } while ($i <= 10);'],
                        ['for', 'Before each round', '0', 'Known number of repeats', 'for ($i = 0; $i <= 10; $i++) { }'],
                    ] as $row): ?>
                        <tr class="border-t border-slate-200 dark:border-slate-800">
                            <th scope="row" class="p-3 font-mono <?= $head ?>"><?= e($row[0]) ?></th>
                            <td class="p-3"><?= e($row[1]) ?></td><td class="p-3"><?= e($row[2]) ?></td><td class="p-3"><?= e($row[3]) ?></td>
                            <td class="p-3 font-mono text-[13px]"><?= e($row[4]) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <h3 class="mt-6 font-semibold <?= $head ?>">break vs continue</h3>
        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border-l-4 border-red-500 bg-red-50 p-4 text-sm dark:bg-red-950/40">
                <p class="font-mono font-semibold">break</p><p>Ends the whole loop. No more rounds run. Result here: 1 2 3 4</p>
            </div>
            <div class="rounded-xl border-l-4 border-teal-500 bg-teal-50 p-4 text-sm dark:bg-teal-950/40">
                <p class="font-mono font-semibold">continue</p><p>Ends only the current round. The loop goes on. Result here: 1 2 3 4 6 7 8 9 10</p>
            </div>
        </div>
    </section>

    <!-- =================== PRACTICE =================== -->
    <section class="rounded-2xl border-2 border-indigo-300 bg-indigo-50 p-5 dark:border-indigo-800 dark:bg-indigo-950/30">
        <h2 class="text-xl font-semibold <?= $head ?>">Test Your Understanding</h2>
        <p class="text-sm">Try each exercise yourself before opening the solution.</p>
        <div class="mt-4 space-y-4">
            <?php foreach ($challenges as $i => $c):
                $n = $i + 1;
                $result = run_example($c['fn']);
            ?>
                <div class="<?= $card ?> min-w-0 p-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-xs font-semibold">CHALLENGE <?= $n ?></span>
                        <span class="rounded-full px-2 py-0.5 text-xs font-medium <?= $c['level'] === 'Easy' ? $tones['emerald'] : $tones['amber'] ?>"><?= $c['level'] ?></span>
                    </div>
                    <p class="mt-1 font-medium <?= $head ?>"><?= e($c['task']) ?></p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button type="button" class="reveal <?= $btn ?>" data-label="Hint" aria-expanded="false" aria-controls="hint-<?= $n ?>">Show Hint</button>
                        <button type="button" class="reveal <?= $btn ?>" data-label="Solution" aria-expanded="false" aria-controls="solution-<?= $n ?>">Show Solution</button>
                    </div>
                    <p id="hint-<?= $n ?>" hidden class="mt-3 rounded-lg bg-amber-50 p-3 text-sm dark:bg-amber-950/40"><?= e($c['hint']) ?></p>
                    <div id="solution-<?= $n ?>" hidden class="mt-3 space-y-3">
                        <?php code_panel('code-solution-' . $n, source_of($c['fn'])); ?>
                        <div class="rounded-xl bg-emerald-50 p-3 dark:bg-emerald-950/40">
                            <p class="mb-1 text-sm font-semibold">Expected output</p>
                            <p class="whitespace-pre-line break-words font-mono text-sm"><?= e($result) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<!-- =================== FOOTER =================== -->
<footer class="mt-10 border-t border-slate-200 py-8 text-center text-sm dark:border-slate-800">
    <p class="font-bold <?= $head ?>">PHP Learning Lab</p>
    <p>Learn. Practice. Build.</p>
    <p class="mt-2 text-xs">PHP Fundamentals • Loop Structures</p>
</footer>

<button type="button" id="to-top" hidden class="fixed bottom-5 right-5 z-40 rounded-full bg-indigo-600 p-3 text-white shadow-lg hover:bg-indigo-700" aria-label="Back to top"><i data-lucide="arrow-up" class="h-5 w-5"></i></button>
<div id="toast" role="status" aria-live="polite" class="pointer-events-none fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white opacity-0 shadow-lg transition-opacity dark:bg-white dark:text-slate-900"></div>

<script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-markup-templating.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/plugins/line-numbers/prism-line-numbers.min.js"></script>

<script>
(() => {
    'use strict';
    const $  = (sel, root = document) => root.querySelector(sel);
    const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];

    /* localStorage can be blocked, so wrap it */
    const store = {
        get(key) { try { return localStorage.getItem(key); } catch { return null; } },
        set(key, value) { try { localStorage.setItem(key, value); } catch {} }
    };

    if (window.lucide) lucide.createIcons();
    if (window.Prism && Prism.highlightAll) Prism.highlightAll();

    /* ---- Theme ---- */
    $('#theme').addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        store.set('phplab-theme', dark ? 'dark' : 'light');
    });

    /* ---- Search + category filter work together ---- */
    const lessons = $$('.lesson');
    let category = 'all';

    function applyFilters() {
        const query = $('#search').value.trim().toLowerCase();
        let visible = 0;
        lessons.forEach(card => {
            const show = (category === 'all' || card.dataset.cat === category)
                && card.dataset.search.toLowerCase().includes(query);
            card.hidden = !show;
            if (show) visible++;
        });
        $('#empty').hidden = visible > 0;
    }
    $('#search').addEventListener('input', applyFilters);
    $$('.filter').forEach(button => button.addEventListener('click', () => {
        category = button.dataset.filter;
        $$('.filter').forEach(b => b.setAttribute('aria-pressed', String(b === button)));
        applyFilters();
    }));

    /* ---- Expand / collapse ---- */
    function setOpen(card, open) {
        $('.card-body', card).hidden = !open;
        const button = $('.toggle-card', card);
        button.setAttribute('aria-expanded', String(open));
        button.firstElementChild.style.transform = open ? '' : 'rotate(-90deg)';
    }
    lessons.forEach(card => {
        $('.toggle-card', card).addEventListener('click', () => setOpen(card, $('.card-body', card).hidden));
        $('.toggle-explain', card).addEventListener('click', event => {
            const hide = event.currentTarget.getAttribute('aria-pressed') !== 'true';
            $$('.explanation', card).forEach(el => el.hidden = hide);
            event.currentTarget.setAttribute('aria-pressed', String(hide));
            event.currentTarget.textContent = hide ? 'Show Explanation' : 'Hide Explanation';
            if (!hide) setOpen(card, true);
        });
    });
    $('#expand-all').addEventListener('click', () => lessons.forEach(c => setOpen(c, true)));
    $('#collapse-all').addEventListener('click', () => lessons.forEach(c => setOpen(c, false)));

    /* ---- Copy code ---- */
    let toastTimer;
    function toast(message) {
        const box = $('#toast');
        box.textContent = message;
        box.style.opacity = '1';
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => box.style.opacity = '0', 1800);
    }
    /* Fallback for http://project.test, where the Clipboard API is unavailable */
    function copyFallback(text) {
        const area = document.createElement('textarea');
        area.value = text;
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        const ok = document.execCommand('copy');
        area.remove();
        return ok;
    }
    $$('.copy-btn').forEach(button => button.addEventListener('click', async () => {
        const text = document.getElementById(button.dataset.copy).textContent;
        let ok = false;
        try { await navigator.clipboard.writeText(text); ok = true; }
        catch { ok = copyFallback(text); }
        toast(ok ? 'Copied!' : 'Copy failed. Select the code and press Ctrl+C.');
    }));

    /* ---- Learning progress ---- */
    let done = [];
    try { done = JSON.parse(store.get('phplab-progress')) || []; } catch {}
    if (!Array.isArray(done)) done = [];
    done = lessons.map(c => c.dataset.id).filter(id => done.includes(id));

    function renderProgress() {
        lessons.forEach(card => {
            const complete = done.includes(card.dataset.id);
            $('.complete', card).checked = complete;
            $('.status', card).textContent = complete ? '✓ Completed' : 'Not completed';
            card.classList.toggle('ring-2', complete);
            card.classList.toggle('ring-emerald-400', complete);
        });
        const percent = Math.round(done.length / lessons.length * 100);
        $('#done-count').textContent = done.length;
        $('#percent').textContent = percent + '%';
        $('#bar-fill').style.width = percent + '%';
        $('#bar').setAttribute('aria-valuenow', percent);
        $('#celebrate').hidden = percent < 100;
    }
    lessons.forEach(card => $('.complete', card).addEventListener('change', event => {
        done = done.filter(id => id !== card.dataset.id);
        if (event.target.checked) done.push(card.dataset.id);
        store.set('phplab-progress', JSON.stringify(done));
        renderProgress();
    }));
    $('#reset').addEventListener('click', () => {
        if (!confirm('Reset all learning progress?')) return;
        done = [];
        store.set('phplab-progress', '[]');
        renderProgress();
    });
    renderProgress();

    /* ---- Multiplication practice ---- */
    $('#table-number').addEventListener('change', event => {
        const n = Number(event.target.value);
        $$('#practice-rows tr').forEach((row, index) => {
            const i = index + 1;
            row.cells[0].textContent = `${n} × ${i}`;
            row.cells[1].textContent = n * i;
        });
    });

    /* ---- Hints and solutions ---- */
    $$('.reveal').forEach(button => button.addEventListener('click', () => {
        const target = document.getElementById(button.getAttribute('aria-controls'));
        target.hidden = !target.hidden;
        button.setAttribute('aria-expanded', String(!target.hidden));
        button.textContent = (target.hidden ? 'Show ' : 'Hide ') + button.dataset.label;
    }));

    /* ---- Back to top ---- */
    const toTop = $('#to-top');
    window.addEventListener('scroll', () => toTop.hidden = window.scrollY < 400, { passive: true });
    toTop.addEventListener('click', () => window.scrollTo({ top: 0 }));
})();
</script>
</body>
</html>