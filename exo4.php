<?php
$menus = ["Accueil", "Produits", "Services", "Contact"];
?>

<nav>
    <?php
    foreach ($menus as $menu) {
        echo "<a href='#'>$menu</a> ";
    }
    ?>
</nav>