<nav>
    <h1>Ajout Capsule</h1>
</nav>
<main>
    <section id="accueil">
        <a href="/index">Retour à l'accueil</a>
    </section>
    <section id="form">
        <form action="/ajout" method="post">
            <label for="titre">Titre:</label>
            <input type="text" name="titre" id="titre" required><br><br>
            <label for="auteur">Auteur:</label>
            <input type="text" name="auteur" id="Auteur" required><br><br>
            <label for="destinataire">Destinataire:</label>
            <input type="text" name="destinataire" id="destinataire" required><br><br>
            <label for="message">Message:</label>
            <textarea name="message" id="message" required></textarea><br><br>
            <label for="theme">Thème:</label>
            <select name="theme" id="theme" required>
                <option value="">Choisir un thème</option>
                <option value="1">Souvenir</option>
                <option value="2">Objectif</option>
                <option value="3">Humour</option>
                <option value="4">Défi</option>
            </select><br><br>
            <label for="date_ouverture">Date d'ouverture:</label>
            <input type="date" name="date_ouverture" id="date_ouverture" required><br><br>
            <button type="submit">Ajouter une capsule</button>
        </form>
    </section>

</main>

<?php render("default", true, [
    "title" => "ajout",
    "css" => "ajout",
    "content" => ob_get_clean(),
]);
?>
