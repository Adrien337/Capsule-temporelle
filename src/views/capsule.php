<?php ob_start();
function isDateExpired(string $date): bool
{
    return new DateTime($date) <= new DateTime("today");
}
function getTimeRemaining(string $date): string
{
    $now = new DateTime();
    $openingDate = new DateTime($date . " 00:00:00");

    if ($openingDate <= $now) {
        return "Ouverte";
    }

    $interval = $now->diff($openingDate);

    return $interval->days .
        " jours, " .
        $interval->h .
        " heures et " .
        $interval->i .
        " minutes";
}
?>

<header>
    <nav>
        <h1>Capsule temporelle</h1>
    </nav>
</header>

<main>
    <section id="capsule">

        <?php if (!empty($error)) { ?>

            <p class="error">
                <?php echo htmlspecialchars(
                    $error["capsule"] ?? $error["global"],
                ); ?>
            </p>

        <?php } elseif ($capsule) { ?>

            <h2>
                <?php echo htmlspecialchars($capsule["titre"]); ?>
            </h2><br>

            <p>
                De <?php echo htmlspecialchars($capsule["auteur"]); ?>
                pour <?php echo htmlspecialchars($capsule["destinataire"]); ?>
            </p><br>

            <p>
                Thème : <?php echo htmlspecialchars($capsule["theme_name"]); ?>
            </p><br>

            <?php if ($isOpen) { ?>

                <div class="capsule-open">
                    <span class="isClosed opened"></span>
                    <h3>Cette capsule est ouverte !</h3><br>

                    <p>
                        <?php echo nl2br(
                            htmlspecialchars($capsule["message"]),
                        ); ?>
                    </p>
                </div>

            <?php } else { ?>

                <div class="capsule-closed">
                    <span class="isClosed closed"></span>
                    <h3>Cette capsule est encore fermée.</h3><br>

                    <p>
                        Date d'ouverture :
                        <?php echo htmlspecialchars(
                            $capsule["date_ouverture"],
                        ); ?>
                    </p>

                    <p>
                        Temps restant :
                        <?php echo getTimeRemaining(
                            $capsule["date_ouverture"],
                        ); ?>
                    </p>
                </div>

            <?php } ?>

        <?php } ?><br>

        <a href="/" class="btn btn-primary">
            Retour à l'accueil
        </a>

    </section>
</main>

<?php render("default", true, [
    "title" => "capsule",
    "css" => "capsule",
    "content" => ob_get_clean(),
]);
?>
