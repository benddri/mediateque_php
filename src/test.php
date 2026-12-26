<?php 
require_once __DIR__.'/functions/dashboard.php';
$ouvrage= RecherchOuvrage($pdo,'Camus');
echo'<pre>';
print_r($ouvrage);
echo'</pre>';



// <?php 
// require_once __DIR__.'/functions/dashboard.php';
// $ouvrage = getAllOuvrages($pdo);
// echo "<pre>";
// print_r($ouvrage);
// echo "</pre>"; 