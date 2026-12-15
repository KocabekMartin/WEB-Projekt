<?php
echo "<title>Sklad elektroniky – přehled položek</title>
      <h1>Sklad elektroniky – přehled položek</h1>";
//1
$prices = [450, 1200, 320, 2500, 890, 1500, 3100];
$prices[] = 950;
$pocet = count($prices);
$index = 1;
$barvaPozadi = "white";
$soucetCen = 0;
$max = 0;
$cenoveRozmezi = 0;
$delitelny100 = 0;

echo "<h2>1. Zakladni udaje</h2>
<p>Celkovy pocet polozek: $pocet</p>
<p>Prvni polozka: $prices[0] Kc | Posledni polozka: $prices[7] Kc </p>";

//2
echo "<h2>2. Tabulka zbozi</h2>
<table border='1'>
<thead>
<tr>
<td>Polozka c.</td>
<td>Cena (Kc)</td>
<td>Cenova kategorie</td>
<td>Pomer k maximu</td>
</tr>
</thead>
<tbody>";
foreach ($prices as $price) {
    if ($price < 500) {
        $kategorie = "Levna";
        $barvaPozadi = "white";
    }
    elseif ($price >= 500 && $price < 2000) {
        $kategorie = "Stredni Trida";
        $barvaPozadi = "white";
    }
    else {
        $kategorie = "Premiova";
        $barvaPozadi = "#fdecea";
    }

    if ($price > $max){
        $max = $price;
    }

    if ($price >= 500 && $price <= 1500) {
        $cenoveRozmezi++;
    }

    if ($price % 100 == 0){
        $delitelny100++;
    }
    echo "<tr style = 'background-color: $barvaPozadi'>
<td>$index</td>
<td>$price</td>
<td>$kategorie</td>
<td><progress value=$price max='3100'></progress></td>";
    $index++;

    $soucetCen += $price;
}

//3
echo "</tbody>

<tfoot>
<tr>
<td colspan='4'><p>Celkova hodnota zbozi na sklade: $soucetCen Kc</p></td>
</tr>
</tfoot>

</table>
";
//4
echo "<h2>3. Statistika skladu</h2>";
$prumerCen = $soucetCen / $pocet;
$prumerCen = round($prumerCen, 2);
echo "<ul>
<li>Prumerna cena polozky: $prumerCen Kc</li>
<li>Nejdrazsi polozka: $max Kc</li>
<li>Pocet polozek v rozmezi 500-1500 Kc: $cenoveRozmezi Kc</li>
<li>Pocet polozek delitelnych 100: $delitelny100</li>
</ul>";

//5
echo "<h2>4. Zpetny vypis cen</h2>";
$pocetPozadu = $pocet - 1;
while ($pocetPozadu >= 0) {
    echo "$prices[$pocetPozadu]";
    if ($pocetPozadu >= 1) {
        echo " | ";
    }
    $pocetPozadu--;
}
