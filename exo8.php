<?php
$produits = ["Ordinateur", "Téléphone", "Imprimante"];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recherche = $_POST["recherche"];

    if (in_array($recherche, $produits)) {
        $message = "Produit trouvé";
    } else {
        $message = "Produit introuvable";
    }
}
?>

<form method="post">
    <input type="text" name="recherche">
    <button type="submit">Rechercher</button>
</form>

<p><?= $message ?></p>