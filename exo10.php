<?php
$employes = [
    ["nom" => "Ali", "poste" => "Développeur", "salaire" => 400000],
    ["nom" => "Fatou", "poste" => "Comptable", "salaire" => 350000],
    ["nom" => "Moussa", "poste" => "Manager", "salaire" => 600000]
];

$totalSalaire = 0;
$maxSalaire = $employes[0];

foreach ($employes as $employe) {

    $totalSalaire += $employe["salaire"];

    if ($employe["salaire"] > $maxSalaire["salaire"]) {
        $maxSalaire = $employe;
    }
}
?>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Poste</th>
        <th>Salaire</th>
    </tr>

    <?php
    foreach ($employes as $employe) {
        echo "<tr>";
        echo "<td>".$employe["nom"]."</td>";
        echo "<td>".$employe["poste"]."</td>";
        echo "<td>".$employe["salaire"]."</td>";
        echo "</tr>";
    }
    ?>
</table>

<h3>Salaire total : <?= $totalSalaire ?> FCFA</h3>

<h3>
Employé le mieux payé :
<?= $maxSalaire["nom"] ?>
(<?= $maxSalaire["salaire"] ?> FCFA)
</h3>