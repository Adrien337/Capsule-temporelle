<?php ob_start();
function isDateExpired(string $date): bool
{
    return new DateTime($date) <= new DateTime("today");
}
function getTimeRemaining(string $date): string
{
    $now = new DateTime();
    $openingDate = new DateTime($date . ' 00:00:00');

    if ($openingDate <= $now) {
        return "Ouverte";
    }

    $interval = $now->diff($openingDate);

    return $interval->days . " jours, "
        . $interval->h . " heures et "
        . $interval->i . " minutes";
}
?>
<header>
    <nav>
        <h1>Capsule temporelle</h1><br>
    </nav>
</header>
<main>
    <section id="description">
        <div>
            <h2>C'est quoi une capsule temporelle ?</h2><br>
            <p>La Capsule temporelle est un site où chacun écrit un message à une personne, que celle-ci ne pourra lire qu'à une date choisie par l'auteur. Tant que la date d'ouverture n'est pas arrivée, la capsule reste fermée. Le destinataire voit seulement son extérieur et le temps qu'il reste avant de pouvoir l'ouvrir.<br><br>
            Une capsule contient un titre, un message, un auteur, un destinataire, un thème (souvenir, objectif, humour ou défi), une date de création et une date d'ouverture.</p><br>
            <a href="/ajout">Créer une capsule</a>
        </div>
    </section><br>
    <section id="capsules">
        <?php foreach ($capsules as $capsule) { ?>
            <div class="card">
                <span class="isClosed <?php echo isDateExpired($capsule["date_ouverture"]) ? 'opened' : 'closed'; ?>"></span>
                <h3 class="card-title"><?php echo $capsule["titre"]; ?></h3><br>
                <p class="card-text">De <?php echo $capsule[
                    "auteur"
                ]; ?> pour <?php echo $capsule["destinataire"]; ?></p><br>
                <?php if (isDateExpired($capsule["date_ouverture"])) { ?>
                    <p class="card-text">
                        <?php echo htmlspecialchars($capsule["message"]); ?>
                    </p>
                <?php } else { ?>
                    <p class="card-text">Cette capsule est fermée</p><br>
                
                    <p class="card-text">
                        Temps restant : 
                        <?php echo getTimeRemaining($capsule["date_ouverture"]); ?>
                    </p>
                <?php } ?><br><br>
                
                <a href="/capsule?id=<?php echo (int) $capsule['id_capsule']; ?>"
                   class="btn btn-primary">
                    Voir la capsule
                </a>
            </div>
        <?php } ?>
    </section>
</main>

<?php render("default", true, [
    "title" => "index",
    "css" => "index",
    "content" => ob_get_clean(),
]);
?>
