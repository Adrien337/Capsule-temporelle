
<?php

$error = [];
$capsule = null;
$isOpen = false;

try {
    $capsuleModel = new Models\User();

    try {
        $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            throw new Exception("Identifiant de capsule invalide.");
        }

        $capsule = $capsuleModel->getCapsuleById($id);

        if (!$capsule) {
            throw new Exception("Capsule introuvable.");
        }

        $openingDate = DateTimeImmutable::createFromFormat(
            "!Y-m-d",
            $capsule["date_ouverture"]
        );

        if (
            !$openingDate ||
            $openingDate->format("Y-m-d") !== $capsule["date_ouverture"]
        ) {
            throw new Exception("Date d'ouverture invalide.");
        }

        $isOpen = $openingDate <= new DateTimeImmutable("today");

    } catch (Exception $e) {
        $error["capsule"] = $e->getMessage();
    }

} catch (Exception $e) {
    $error["global"] = "Échec de l'importation";
}

render("capsule", false, [
    "error" => $error,
    "capsule" => $capsule,
    "isOpen" => $isOpen,
]);
