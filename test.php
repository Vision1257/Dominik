<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <title>Übung Kapitel 9</title>
</head>

<body>
    <h1>Umfrage mit Gewinnspiel</h1>
    <p>Wir freuen uns, dass Sie an unserer kleinen Umfrage zu unserer Webseite teilnehmen! Unter allen Teilnehmern
        verlosen wir drei Präsentkörbe.</p>
    <form action=<?php echo $_SERVER['SCRIPT_NAME'] ?> method="post">
        <p>Vorname und Nachname <input name="name"></p>
        <p>Straße <input name="strasse"></p>
        <p>PLZ und Ort <input name="ort"></p>
        <p><strong>Bitte wählen Sie die Antwort aus, die für Sie am ehesten zutrifft:</strong></p>
        <p style="background-color: #bebebe">
            Wie gefüllt Ihnen unser Internetangebot?<br>
            <input type="radio" name="auf" value="1"> sehr gut<br>
            <input type="radio" name="auf" value="2"> gut<br>
            <input type="radio" name="auf" value="3"> nicht so gut<br>
            <input type="radio" name="auf" value="4"> gar nicht
        </p>
        <p style="background-color: #cccccc">
            Wie beurteilen Sie den Informationsgehalt unserer Webseite?<br>
            <input type="radio" name="info" value="1"> sehr informativ<br>
            <input type="radio" name="info" value="2"> die eine oder andere Information fehlt<br>
            <input type="radio" name="info" value="3"> es fehlen sehr viele wichtige Informationen
        </p>
        <p style="background-color: #ededed">
            Wie kommen Sie mit dem Bestellsystem zurecht?<br>
            <input type="radio" name="system" value="1"> sehr gut<br>
            <input type="radio" name="system" value="2"> gut<br>
            <input type="radio" name="system" value="3"> nicht besonders gut<br>
            <input type="radio" name="system" value="4"> gar nicht
        </p>
        <p>Möchten Sie uns noch etwas mitteilen? <input type="text" size="50" name="mitteilung"></p>
        <p><input type="submit" name="alle" value="Alle Bewertungen ausgeben"></p>
        <p><input type="submit" name="letzter" value="Letzte Bewertungen ausgeben"></p>
        <p><input type="submit" name="löschen" value="Letzte Bewertungen löschen"></p>
        <p><input type="submit" name="absenden" value="Absenden"></p>

    </form>


</body>

</html>

<?php

if (isset($_POST['absenden'])) {
    $name = $_POST['name'];
    $strasse = $_POST['strasse'];
    $PLZ = $_POST['ort'];
    $Angebot = $_POST["auf"];
    $Info = $_POST["info"];
    $Bestellsystem = $_POST["system"];



    $file = fopen("test.csv", "a");
    $daten = array(
        $name,
        $strasse,
        $PLZ,
        $Angebot,
        $Info,
        $Bestellsystem,
        $Mitteilung
    );
    fputcsv($file, $daten, ";");
    fclose($file);
}

if (isset($_POST["alle"])) {
    $file = fopen("test.csv", "r");
    while (($daten = fgetcsv($file, 1000, ";")) !== false) {
        echo implode(" | ", $daten) . "<br>";
    }
    fclose($file);

}

if (isset($_POST["letzter"])) {

    $file = fopen("test.csv", "r");

    while (($daten = fgetcsv($file, 1000, ";")) !== false) {
        $letzte = $daten;
    }

    fclose($file);

    echo implode(" | ", $letzte);

}

if (isset($_POST["löschen"])) {

    $file = fopen("test.csv", "r");

    $alleDaten = array();

    while (($daten = fgetcsv($file, 1000, ";")) !== false) {
        $alleDaten[] = $daten;
    }

    fclose($file);

    array_pop($alleDaten);

    $file = fopen("test.csv", "w");

    foreach ($alleDaten as $zeile) {
        fputcsv($file, $zeile, ";");
    }

    fclose($file);

   
}

?>