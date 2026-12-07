<?php
$points = [18, 24, 12, 30, 27, 9, 21, 15];
$points[] = 24;
$excellentThreshold = 25;
$sum = 0;
$maximum = $points[0];
$successfulCount = 0;
$excellentCount = 0;

foreach ($points as $point) {
    $sum += $point;

    if ($point > $maximum) {
        $maximum = $point;
    }

    if ($point >= 15) {
        $successfulCount++;
    }

    if ($point >= $excellentThreshold) {
        $excellentCount++;
    }
}
 $average = (int) round($sum / count($points));
?>
<h1>Vyhodnocení písemného testu</h1>
<h2>A - Základní údaje</h2>
<p>Počet žáků: <?= count($points) ?></p>
<p>První výsledek: <?= $points[0] ?> bodů</p>
<p>Poslední výsledek: <?= $points[count($points) - 1] ?> bodů</p>
<h2>B - Seznam výsledků</h2>
<ol>
    <?php foreach ($points as $point): ?>
        <li><?= $point ?> bodů</li>
    <?php endforeach; ?>
</ol>
<h2>C - Součet a průměr</h2>
    <p>Součet bodů: <?= $sum ?></p>
    <p>Průměr: <?= $average ?> bodů</p>
<h2>D - Úspěšnost záků</h2>
<p>Uspělo <?= $successfulCount ?> z <?= count($points) ?> žáků</p>
<p>Neuspělo <?= count($points) - $successfulCount ?> z <?= count($points) ?> žáků</p>
<h2>E - výborní a maximum</h2>
<p>Výborných výsledků (>= <?= $excellentThreshold ?> bodů): <?= $excellentCount ?></p>
<p>Nejvyšší počet bodů: <?= $maximum ?></p>


<p>tmp</p>