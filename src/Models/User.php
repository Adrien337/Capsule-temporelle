<?php

namespace Models;

use Exception;
use DateTime;
use PDO;

class User extends Database
{
    private $id_capsule;
    private $titre;
    private $message;
    private $auteur;
    private $date_ouverture;
    private $destinataire;
    private $id_theme;

    public function getIdCapsule()
    {
        return $this->id_capsule;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function setTitre($value)
    {
        if (empty($value)) {
            throw new Exception("Titre is required");
        }
        $value = trim(htmlspecialchars($value));
        if (1 > strlen($value) || strlen($value) > 100) {
            throw new Exception("Titre must be between 1 and 100 characters");
        }

        $this->titre = $value;
    }

    public function getAuteur()
    {
        return $this->auteur;
    }

    public function setAuteur($value)
    {
        if (empty($value)) {
            throw new Exception("Auteur is required");
        }
        $value = trim(htmlspecialchars($value));
        if (1 > strlen($value) || strlen($value) > 50) {
            throw new Exception("Auteur must be between 1 and 50 characters");
        }

        $this->auteur = $value;
    }

    public function getmessage()
    {
        return $this->message;
    }

    public function setmessage($value)
    {
        if (empty($value)) {
            throw new Exception("Message is required");
        }
        $value = trim(htmlspecialchars($value));

        $this->message = $value;
    }

    public function getDateOuverture()
    {
        return $this->date_ouverture;
    }

    public function setDateOuverture($value)
    {
        $date = DateTime::createFromFormat("Y-m-d", $value);

        if (!$date || $date->format("Y-m-d") !== $value) {
            throw new Exception("Invalid opening date");
        }

        $this->date_ouverture = $value;
    }

    public function getDestinataire()
    {
        return $this->destinataire;
    }

    public function setDestinataire($value)
    {
        if (empty($value)) {
            throw new Exception("Destinataire is required");
        }
        $value = trim(htmlspecialchars($value));
        if (1 > strlen($value) || strlen($value) > 50) {
            throw new Exception(
                "Destinataire must be between 1 and 50 characters",
            );
        }

        $this->destinataire = $value;
    }

    public function getIdTheme()
    {
        return $this->id_theme;
    }

    public function setIdTheme($value)
    {
        if (empty($value)) {
            throw new Exception("Destinataire is required");
        }
        $value = trim(htmlspecialchars($value));

        $this->id_theme = $value;
    }

    public function getAllCapsules()
    {
        $queryExecute = $this->db->prepare(
            "SELECT
			capsule.id_capsule,
			capsule.titre,
			capsule.message,
			capsule.auteur,
			capsule.date_creation,
			capsule.date_ouverture,
			capsule.destinataire,
			capsule.id_theme,
			theme.nom_theme as theme_name
			FROM
			capsule
			INNER JOIN theme ON capsule.id_theme = theme.id_theme",
        );

        $queryExecute->execute();

        $capsules = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

        return $capsules;
    }

    public function getCapsuleById($value)
    {
        $queryExecute = $this->db->prepare("
            SELECT
                capsule.id_capsule,
                capsule.titre,
                capsule.message,
                capsule.auteur,
                capsule.date_creation,
                capsule.date_ouverture,
                capsule.destinataire,
                capsule.id_theme,
                theme.nom_theme AS theme_name
            FROM capsule
            INNER JOIN theme ON capsule.id_theme = theme.id_theme
            WHERE capsule.id_capsule = :id
            LIMIT 1
        ");
        $queryExecute->bindValue(":id", $value, PDO::PARAM_INT);

        $queryExecute->execute();

        return $queryExecute->fetch(PDO::FETCH_ASSOC);
    }

    public function addCapsule()
    {
        $queryExecute = $this->db->prepare("
            INSERT INTO capsule (
                titre,
                message,
                auteur,
                date_ouverture,
                destinataire,
                id_theme
            )
            VALUES (
                :titre,
                :message,
                :auteur,
                :date_ouverture,
                :destinataire,
                :id_theme
            )
        ");

        $queryExecute->bindValue(":titre", $this->titre, PDO::PARAM_STR);
        $queryExecute->bindValue(":message", $this->message, PDO::PARAM_STR);
        $queryExecute->bindValue(":auteur", $this->auteur, PDO::PARAM_STR);
        $queryExecute->bindValue(
            ":date_ouverture",
            $this->date_ouverture,
            PDO::PARAM_STR,
        );
        $queryExecute->bindValue(
            ":destinataire",
            $this->destinataire,
            PDO::PARAM_STR,
        );
        $queryExecute->bindValue(":id_theme", $this->id_theme, PDO::PARAM_INT);

        return $queryExecute->execute();
    }
}
