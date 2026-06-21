<?php
$etudiants = [
    ["nom" => "Ali", "note" => 12],
    ["nom" => "Fatou", "note" => 8],
    ["nom" => "Awa", "note" => 15],
    ["nom" => "Moussa", "note" => 9]
];
?>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Note</th>
        <th>Statut</th>
    </tr>

    <?php
    foreach ($etudiants as $etudiant) {

        if ($etudiant["note"] >= 10) {

            $statut = "Admis";

            echo "<tr>";
            echo "<td>".$etudiant["nom"]."</td>";
            echo "<td>".$etudiant["note"]."</td>";
            echo "<td>".$statut."</td>";
            echo "</tr>";
        }
    }
    ?>
</table>
