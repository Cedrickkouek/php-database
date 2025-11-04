<?php
    require_once "./app/components/doctype.php";
    require_once "./app/components/header.php";
    require_once "./app/components/footer.php";
?>
<?php makeDoctype([
    "title" => "Liste des pokemons",
    "links" => ["./public/stylesheets/pages/pokemons.css"]
]); ?>
    <?php makeHeader(); ?>

    <main class="container">
        <h1>Liste des pokemons</h1>
    </main>
<?php makeFooter(); ?>