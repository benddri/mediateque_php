<?php 
session_start();
//protection de la pages

if (!isset($_SESSION['username'])) {
    header('Location:login.php');
    exit;
}
require_once __DIR__.'/functions/dashboard.php';
$sql ="SELECT prets.id,adherents.nom,adherents.prenom,ouvrages.titre,prets.date_sortie,prets.date_retour_prevue,prets.date_retour_reelle FROM prets INNER JOIN adherents ON prets.adherents_id=adherents.id INNER JOIN ouvrages "




?>