<?php

$error = [];

try {
    $capsule = new Models\User();
    try {
        $capsules = $capsule->getAllCapsules();
    } catch (Exception $e) {
        $error["capsules"] = $e->getMessage();
    }
} catch (Exception $e) {
    $error["global"] = 'Échec de l\'importation';
}

if (empty($error)) {
    // redirectTo("/");
    
} else {
    $error["global"] = 'Echec de l\'enregistrement';
}

render("index", false, [
    "error" => $error,
    "capsules" => $capsules,
]);
