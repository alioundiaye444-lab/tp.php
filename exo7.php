<?php
$contacts = [
    ["nom" => "Ali", "telephone" => "770000001"],
    ["nom" => "Fatou", "telephone" => "770000002"]
];
?>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Action</th>
    </tr>

    <?php
    foreach ($contacts as $contact) {
        echo "<tr>";
        echo "<td>".$contact["nom"]."</td>";
        echo "<td>".$contact["telephone"]."</td>";
        echo "<td><button>Voir</button></td>";
        echo "</tr>";
    }
    ?>
</table>