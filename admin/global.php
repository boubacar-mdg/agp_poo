<?php
@session_start();
$agp_host = "localhost";
$agp_port = "3306";
$agp_user = "root";
$agp_pass = "";
$agp_database = "agp";
try {
 // on se connecte à la base de données en PDO-PHP
 $agp = new PDO('mysql:host='.$agp_host.';
                       port='.$agp_port.';
                       dbname='.$agp_database, $agp_user, $agp_pass
                     );
 // on demande de vraies requêtes préparées au serveur et non des requêtes préparées émulées
 $agp->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

 } catch (Exception $e) {

 die('<p style=\"font:14px calibri;\">La connexion à la base de donnée est impossible: </p> ' . $e->getMessage());

 }

 if(isset($_SESSION['admin'])){
 $mail = $_SESSION['admin'];
 $query = $agp->prepare("SELECT * FROM users WHERE email = :mymail LIMIT 1");
 $query->bindValue(":mymail", $mail, PDO::PARAM_STR);
 $query->execute();
 $row = $query->rowCount();
 if($row > 0){
   $compte1 = $query->fetch(PDO::FETCH_ASSOC);
 } else {
 session_destroy();
 exit();
 }
 }

// Instantiation des classes

// RECUPERATION DES DONNES DE LA SESSION DE L'UTILISATEUR
 ?>
