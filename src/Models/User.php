<?php

namespace Models;

use Exception;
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
		if (empty($value))	throw new Exception('Titre is required');
		$value = trim(htmlspecialchars($value));
		if (1 > strlen($value) || strlen($value) > 100) throw new Exception('Titre must be between 1 and 100 characters');

		$this->titre = $value;
	}
	
	public function getAuteur()
	{
		return $this->auteur;
	}
	
	public function setAuteur($value)
	{
		if (empty($value)) throw new Exception('Auteur is required');
		$value = trim(htmlspecialchars($value));
		if (1 > strlen($value) || strlen($value) > 50) throw new Exception('Auteur must be between 1 and 50 characters');

		$this->auteur = $value;
	}

	public function getmessage()
	{
		return $this->message;
	}
	
	public function setmessage($value)
	{
		if (empty($value)) throw new Exception('Message is required');
		$value = trim(htmlspecialchars($value));

		$this->message = $value;
	}

	public function getDateOuverture()
	{
		return $this->date_ouverture;
	}
	
	public function setDateOuverture($value)
	{
		if (empty($value)) throw new Exception('Date_ouverture is required');
		$value = trim(htmlspecialchars($value));

		$this->date_ouverture = $value;
	}
	
	public function getDestinataire()
	{
		return $this->destinataire;
	}
	
	public function setDestinataire($value)
	{
		if (empty($value)) throw new Exception('Destinataire is required');
		$value = trim(htmlspecialchars($value));
		if (1 > strlen($value) || strlen($value) > 50) throw new Exception('Destinataire must be between 1 and 50 characters');

		$this->destinataire = $value;
	}

	public function getIdTheme()
	{
		return $this->id_theme;
	}
	
	public function setIdTheme($value)
	{
		if (empty($value)) throw new Exception('Destinataire is required');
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
			INNER JOIN theme ON capsule.id_theme = theme.id_theme"
		);

		$queryExecute->execute();
	
		$capsules = $queryExecute->fetchAll(PDO::FETCH_ASSOC);

		return $capsules;
    }
}
