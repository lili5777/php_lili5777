<?php

$jml = $_GET['jml'];
echo "<table border=1>\n";
for ($a = $jml; $a > 0; $a--) {
    echo "<tr>\n";
    $totalrow = 0;
    for ($b = $a; $b > 0; $b--) {
        $totalrow += $b;
    }
    echo "<td colspan=\"$jml\">TOTAL: $totalrow</td>\n";
    echo "</tr>\n";
    echo "<tr>\n";
    for ($b = $a; $b > 0; $b--) {
        echo "<td>$b</td>";
    }
    echo "</tr>\n";
}
echo "</table>";
