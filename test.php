<!DOCTYPE html>
<!-- saved from url=(0102)https://lernplattform.bycs.de/pluginfile.php/114824092/mod_resource/content/1/26_formular_umfrage.html -->
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <title>Übung Kapitel 9</title>
</head>

<body>


    <h1>Umfrage mit Gewinnspiel</h1>
    <p>Wir freuen uns, dass Sie an unserer kleinen Umfrage zu unserer Webseite teilnehmen! Unter allen Teilnehmern verlosen wir drei Präsentkörbe.</p>
    <form action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="POST">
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
        <p><input type="submit" name="absenden" value="Absenden"></p>

     <?php
if (isset($_POST["absenden"])) {

    $name       = $_POST["name"];
    $strasse    = $_POST["strasse"];
    $ort        = $_POST["ort"];
    $auf        = $_POST["auf"];
    $info       = $_POST["info"];
    $system     = $_POST["system"];
    $mitteilung = $_POST["mitteilung"];

    $zeile = "$name;$strasse;$ort;$auf;$info;$system;$mitteilung\n";

    $datei = fopen("umfrage.csv", "a");

    fwrite($datei, $zeile);

    fclose($datei);

    echo "<p>Vielen Dank! Ihre Daten wurden gespeichert.</p>";
}
?>



    </form>

</body>

</html>