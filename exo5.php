<?php
$prenoms = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prenom = trim($_POST["prenom"]);

    if (!empty($prenom)) {
        $prenoms[] = $prenom;
    } else {
        echo "Veuillez saisir un prénom.";
    }
}
?>

<form method="post">
    <input type="text" name="prenom">
    <button type="submit">Envoyer</button>
</form>

<?php
if (!empty($prenoms)) {
    echo "<h3>Liste des prénoms :</h3>";
    echo "<ul>";

    foreach ($prenoms as $p) {
        echo "<li>$p</li>";
    }

    echo "</ul>";
}
?>