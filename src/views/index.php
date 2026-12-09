<?php ob_start(); ?>
<header>
    <nav>
        <h1>Capsule temporelle</h1>
    </nav>
</header>
<main>
    <section id="description">
        <div>
            <h2>C'est quoi une capsule temporelle ?</h2><br>
            <p>La Capsule temporelle est un site où chacun écrit un message à une personne, que celle-ci ne pourra lire qu'à une date choisie par l'auteur. Tant que la date d'ouverture n'est pas arrivée, la capsule reste fermée. Le destinataire voit seulement son extérieur et le temps qu'il reste avant de pouvoir l'ouvrir.<br>
            Une capsule contient un titre, un message, un auteur, un destinataire, un thème (souvenir, objectif, humour ou défi), une date de création et une date d'ouverture.</p><br>
            <button>Créer une capsule</button>
        </div>
    </section>
        <?php foreach ($capsules as $capsule) { ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?php echo $capsule["titre"]; ?></h3>
                    <p class="card-text"><?php echo $capsule["message"]; ?></p>
                </div>
                <div class="card-footer">
                    <p class="card-text"><?php echo $capsule["auteur"]; ?></p>
                    <p class="card-text"><?php echo $capsule[
                        "destinataire"
                    ]; ?></p>
                    <p class="card-text"><?php echo $capsule[
                        "date_ouverture"
                    ]; ?></p>
                    <a href="/capsule?<?php echo $capsule[
                        "id_capsule"
                    ]; ?>" class="btn btn-primary">Ouvrir la capsule</a>
                </div>
            </div>
        <?php } ?>
    <section id="cards">
    </section>
</main>

<?php render("default", true, [
    "title" => "index",
    "css" => "index",
    "content" => ob_get_clean(),
]);
?>
