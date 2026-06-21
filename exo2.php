
<?php
$etudiants = ["Ali", "Fatou", "Moussa", "Awa"];
?>

<table border="1">
    <tr>
        <th>Nom</th>
    </tr>

    <?php
    foreach ($etudiants as $etudiant) {
        echo "<tr><td>$etudiant</td></tr>";
    }
    ?>
</table>