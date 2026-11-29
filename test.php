<html>
<head>
    <title>Musikdatenbank</title>
</head>
<body>

<h3>Meine Musik</h3>

<?php

$datensatz[] = array("Brave new world", "Iron Maiden", "6:19", "Brave new world");
$datensatz[] = array("Tasty Pudding", "Miles Davis", "3:22", "Giant Of Jazz");
$datensatz[] = array("Thought I Knew", "Patrice", "3:28", "How do You Call it?");
$datensatz[] = array("We will rock you", "Queen", "3:02", "God Save The Queen");
$datensatz[] = array("It's only love", "Simply Red", "3:52", "Greatest Hits");
$datensatz[] = array("Jericho", "Sportfreunde Stiller", "3:31", "So wie einst Real Madrid");

// Buttons
?>

<form method="GET">
    <button type="submit" name="sort" value="0">Nach Titel sortieren</button>
    <button type="submit" name="sort" value="1">Nach Interpret sortieren</button>
    <button type="submit" name="sort" value="2">Nach Dauer sortieren</button>
    <button type="submit" name="sort" value="3">Nach Album sortieren</button>
</form>

<?php

// Gewählte Sortierspalte
$sortierSpalte = isset($_GET["sort"]) ? (int)$_GET["sort"] : -1;

// Sortieren
if ($sortierSpalte >= 0 && $sortierSpalte <= 3) {

    $sortierSpaltenArr = array();

    foreach ($datensatz as $zeile) {
        $sortierSpaltenArr[] = strtolower($zeile[$sortierSpalte]);
    }

    array_multisort($sortierSpaltenArr, SORT_ASC, $datensatz);
}

// Tabelle ausgeben

echo "<table border='1'>";

echo "<tr>
    <th>Nr.</th>
    <th>Titel</th>
    <th>Interpret</th>
    <th>Dauer</th>
    <th>Album</th>
</tr>";

$nr = 1;

foreach ($datensatz as $zeile) {

    list($titel, $interpret, $dauer, $album) = $zeile;

    echo "<tr align='center'>
        <td>$nr</td>
        <td>$titel</td>
        <td>$interpret</td>
        <td>$dauer</td>
        <td>$album</td>
    </tr>";

    $nr++;
}

echo "</table>";

?>

</body>
</html>