<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Données reçues</title>
</head>
<body>
<h1>Vos Données</h1>

<?php
if (!empty($_GET)) {
    echo "<h2>Donnees recues en mode GET</h2>";
    echo "<ul>";
    foreach ($_GET as $nom => $val) {
        if (is_array($val)) {
            echo "<li>$nom : <ul>";
            foreach ($val as $val2) {
                echo "<li>$val2</li>";
            }
            echo "</ul></li>";
        } else {
            echo "<li>$nom : $val</li>";
        }
    }
    echo "</ul>";
} else if (!empty($_POST)) {
    echo "<h2>Donnes recues en mode POST</h2>";
    echo "<ul>";
    foreach ($_POST as $nom => $val) {
        if (is_array($val)) {
            echo "<li>$nom : <ul>";
            foreach ($val as $val2) {
                echo "<li>$val2</li>";
            }
            echo "</ul></li>";
        } else {
            echo "<li>$nom : $val</li>";
        }
    }
    echo "</ul>";
} else {
    echo "Aucune donnee n'a ete recue (ni en mode GET, ni en mode POST)";
}
?>
</body>
