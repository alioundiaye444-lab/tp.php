<?php
$produits = ["Ordinateur", "Téléphone", "Imprimante", "Clavier"];

echo "<ul>";
foreach ($produits as $produit) {
    echo "<li>$produit</li>";
}
echo "</ul>";

echo "Nombre total de produits : " . count($produits);
?>