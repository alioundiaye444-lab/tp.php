<?php
$produits = [
    ["nom" => "PC Portable", "prix" => 350000],
    ["nom" => "Téléphone", "prix" => 150000]
];
?>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prix HT</th>
        <th>Prix TTC</th>
    </tr>

    <?php
    foreach ($produits as $produit) {
        $ttc = $produit["prix"] * 1.18;

        echo "<tr>";
        echo "<td>".$produit["nom"]."</td>";
        echo "<td>".$produit["prix"]."</td>";
        echo "<td>".$ttc."</td>";
        echo "</tr>";
    }
    ?>
</table>