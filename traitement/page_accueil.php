<?php

session_start();

if (isset($_POST["choix_niveau"])) {
    $niveau = $_POST["choix_niveau"];
    $matiere = $_SESSION["matiere"];
    $_SESSION["niveau"] = $niveau;
    header("Location: /School_Science/cours_$matiere/pages_accueil_$matiere/$niveau.php");
    exit();
}

if (isset($_POST["choix_matiere"])) {
    $matiere = $_POST["choix_matiere"];
    $niveau = $_SESSION["niveau"];
    $_SESSION["matiere"] = $matiere;
    header("Location: /School_Science/cours_$matiere/pages_accueil_$matiere/$niveau.php");
    exit();
}

?>