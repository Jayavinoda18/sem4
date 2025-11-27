<?php
if (!isset($_POST['n1']) || !isset($_POST['n2'])) {
    echo "<h3>Please enter both numbers.</h3>";
    exit;
}

$n1 = intval($_POST['n1']);
$n2 = intval($_POST['n2']);

if ($n1 > $n2) {
    echo "<h3 style='color:red;'>Error: n1 should be less than or equal to n2.</h3>";
    exit;
}

echo "<h2>Prime Numbers Between $n1 and $n2</h2>";

function isPrime($num) {
    if ($num < 2) return false;
    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false;
    }
    return true;
}

$found = false;

for ($i = $n1; $i <= $n2; $i++) {
    if (isPrime($i)) {
        echo $i . " ";
        $found = true;
    }
}

if (!$found) {
    echo "<p>No prime numbers found in this range.</p>";
}
?>
