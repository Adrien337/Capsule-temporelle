<?php

$error = [];
if (!empty($_POST)) {
    try {
        $capsule = new Models\User();
        try {
            $titre = $capsule->setTitre($_POST['titre']);
        } catch (Exception $e) {
            $error['titre'] = $e->getMessage();
        }
        try {
            $message = $capsule->setmessage($_POST['message']);
        } catch (Exception $e) {
            $error['message'] = $e->getMessage();
        }
        try {
            $auteur = $capsule->setAuteur($_POST['auteur']);
        } catch (Exception $e) {
            $error['auteur'] = $e->getMessage();
        }
        try {
            $date_ouverture = $capsule->setDateOuverture($_POST['date_ouverture']);
        } catch (Exception $e) {
            $error['date_ouverture'] = $e->getMessage();
        }
        try {
            $destinataire = $capsule->setDestinataire($_POST['destinataire']);
        } catch (Exception $e) {
            $error['destinataire'] = $e->getMessage();
        }
        try {
            $theme = $capsule->setIdTheme($_POST['theme']);
        } catch (Exception $e) {
            $error['theme'] = $e->getMessage();
        }
        if (empty($error)) {
            try {
                $capsule->addCapsule();
                redirectTo("/index");
            } catch (Exception $e) {
                $error['add'] = $e->getMessage();
            }
        }
    } catch (Exception $e) {
        $error["global"] = 'Echec de l\'enregistrement';
    }
}

render("ajout", false, [
    "error" => $error,
]);
