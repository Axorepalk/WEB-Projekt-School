<?php
$movies = ["I want to eat your pancreas", "Silent Voice", "Your lie in April", "Oppenheimer"];

echo "První film: " . $movies[0] . "<br>";
echo "Poslední film: " . $movies[3] . "<br>";

$movies[] = "Demon Slayer: Kimetsu no Yaiba – The Movie: Mugen Train";

echo "V seznamu je celkem " . count($movies) . " filmů.";

echo "<ol>\n";
foreach ($movies as $movie) {
    echo "<li>" . htmlspecialchars($movie, ENT_QUOTES, "UTF-8") . "</li>\n";
}
echo "</ol>";

$grades = [1, 2, 1, 3, 2, 1, 4];
$sum = 0;

foreach ($grades as $grade) {
    $sum += $grade;
}

$average = $sum / count($grades);

echo "Aritmetický průměr: " . round($average, 2);

$temperatures = [18, 22, 25, 19, 27, 24, 16];
$daysCount = 0;

foreach ($temperatures as $temperature) {
    if ($temperature >= 23) {
        echo $temperature . " °C<br>";
        $daysCount++;
    }
}

echo "Počet dnů s teplotou alespoň 23 °C: " . $daysCount;
?>