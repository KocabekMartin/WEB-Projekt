<?php
echo "<body style='background-color:#bf2d46'>";
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
$pocetZaku = count($points);
echo "<h1 style='color: aqua'>==A==</h1>";
echo "<h3>Celkovy pocet zaku: $pocetZaku</h3>";
echo "<h3>Prvni vysledek: $points[0]</h3>";
echo "<h3>Posledni vysledek: $points[8]</h3>";
echo "<br>";
echo "<h1 style='color: blue'>==B==</h1>";
echo "<ol>";
foreach ($points as $point) {
    echo "<li>$point</li>";
}
echo "</ol>";
echo "<h1 style='color: aquamarine'>==C==</h1>";
$sum = 0;
foreach ($points as $point) {
    $sum = $sum + $point;
}
$prumer = $sum / $pocetZaku;
echo "<h3>Celkovy pocet bodu: $sum</h3>";
echo "<h3>Prumerny pocet bodu: $prumer</h3>";
echo "<h1 style='color: royalblue;'>==D==</h1>";
$splnilo = 0;
$nesplnilo = 0;
foreach ($points as $point) {
    if ($point >= 15) {
        $splnilo++;
    }
    else {
        $nesplnilo++;
    }
}
echo "<h3>Test splnilo: $splnilo zaku</h3>";
echo "<h3>Test nesplnilo: $nesplnilo zaku</h3>";
echo "<h1 style='color: skyblue;'>==E==</h1>";
$vyborny = 0;
$max = 0;
foreach ($points as $point) {
    if ($point >= 25) {
        $vyborny++;
        if ($point > $max) {
            $max = $point;
        }
    }
}
echo "<h3>Vybornych zaku: $vyborny (25+ bodu)</h3>";
echo "<h3>Max pocet bodu: $max </h3>";