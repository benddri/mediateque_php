<?php 
session_start();
//protection de la page
if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}

require_once __DIR__.'/functions/dashboard.php';
//recuperer l'id
