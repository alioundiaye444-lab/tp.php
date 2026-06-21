<?php
$user = [
    "nom" => "Diallo",
    "prenom" => "Awa",
    "email" => "awa@gmail.com"
];
?>

<div style="border:1px solid black; width:300px; padding:10px;">
    <h3>Informations utilisateur</h3>
    <p><strong>Nom :</strong> <?= $user["nom"] ?></p>
    <p><strong>Prénom :</strong> <?= $user["prenom"] ?></p>
    <p><strong>Email :</strong> <?= $user["email"] ?></p>
</div>