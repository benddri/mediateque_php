<?php

require_once __DIR__ . '/../db.php';


// Récupérer le nombre total des ouvrages

function getTotalOuvrages($pdo)
{
    $data = "SELECT COUNT(*) FROM ouvrages";

    $stmt = $pdo->query($data);

    return $stmt->fetchColumn();
}


// Récupérer le nombre total des Adherents
function getTotalAdherents($pdo)
{
    $data = "SELECT COUNT(*) FROM adherents";

    $stmt = $pdo->query($data);

    return $stmt->fetchColumn();
}


// Récupérer le nombre total des Emprunts en cours
function getEmprintEncours($pdo)
{
    $data = "SELECT COUNT(*) FROM prets
            WHERE date_retour_reelle IS NULL";

    $stmt = $pdo->query($data);

    return $stmt->fetchColumn();
}

// Récupérer le nombre total des Emprunts Emprunt en retard

function getEmpruntsEnRetard($pdo)
{
    $sql = "SELECT COUNT(*) FROM prets
            WHERE date_retour_reelle IS NULL
            AND date_retour_prevue < CURDATE()";

    $stmt = $pdo->query($sql);

    return $stmt->fetchColumn();
}
// Récupérer le nombre total des Emprunts Emprunt en retard

function getDerniersEmprunts($pdo)
{
    $sql = "SELECT
                prets.id,
                adherents.nom,
                adherents.prenom,
                ouvrages.titre,
                prets.date_sortie
            FROM prets
             JOIN adherents
                ON prets.adherent_id = adherents.id
             JOIN ouvrages
                ON prets.ouvrage_id = ouvrages.id
            ORDER BY prets.date_sortie DESC
            LIMIT 5";

    $stmt = $pdo->query($sql);

    return $stmt->fetchAll();
}

function getAllOuvrages($pdo){
    $sql = "SELECT * FROM ouvrages";

    $stmt= $pdo->query($sql);

    return $stmt->fetchAll();
}
 function RecherchOuvrage($pdo,$serch){
    $sql = "SELECT * FROM ouvrages
    WHERE titre LIKE :titre
    OR auteur LIKE :auteur";

    $stmt=$pdo->prepare($sql);
    $serch= "%$serch%";
    $stmt->execute(['titre'=>$serch,'auteur' => $serch]);
    return $stmt->fetchAll();


 }
