<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Běžecký deník – Varianta A</title>
</head>
<body>
    <?php $minutes = [25, 50, 19, 65, 40, 20, 75, 35]; ?>
    <h2>1.</h2>
    <p>Celkový počet tréninků: 8</p>
    <p>délka prvního tréninku: <?php echo $minutes[0] ?> </p>
    <p>délka prvního tréninku: <?php echo $minutes[7] ?> </p>
    <h2>2.</h2>
    <table border="1">
        <thead>
        </thead>
        <tbody>
            <tr>
                <th>Trénink</th>
                $trenink = 1
                    <?php foreach ($minutes as $minute) {
                        ?> <td><?php echo $trenink;
                         $trenink++ ?></td> <?php
                        }?>
            </tr>
            <tr>
                <td>Čas</td>
                
            </tr>
        </tbody>
    </table>
    <h2>3.</h2>
    <h2>4.</h2>
    <ul>
        <li>Průměrná délka tréninku : <?php $avgDelka = ($minutes[0] + $minutes[1] + $minutes[2] + $minutes[3] + $minutes[4] + $minutes[5] + $minutes[6] + $minutes[7]) / 8 + 0.005; echo $avgDelka?> minut</li>
        <li>Nejdelší trénink: <?php
        $max = 0;
        foreach ($minutes as $minute) {
            if ($minute > $max) {
                $max = $minute;
            }
        } echo $max; ?> minut</li>
        <li>Počet trénink v rozmezí 25-50 minut: 
            <?php $pocet = 0;
            foreach ($minutes as $minute) {
                if ($minute >= 25 && $minute <= 50) {
                    $pocet++;
                }
            }
            echo $pocet?>
        </li>
    </ul>
</body>
</html>
