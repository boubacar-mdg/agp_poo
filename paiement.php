<?php
// Importation du fichier d'accès globall
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (!User::isLogged()) {
    Redirection::target($url_site . '/connexion');
}

$stmt = $agp->prepare("INSERT INTO paiement (id_user,caution,date,montant_a_payer) VALUES (:uID,:caution,:time,:amount)");
$stmt->bindValue(':uID', $compte['id'], PDO::PARAM_INT);
if ($compte['rank'] > 1) {
    $stmt->bindValue(':caution', 0, PDO::PARAM_INT);
} else {
    $stmt->bindValue(':caution', 100000, PDO::PARAM_INT);
}
if ($compte['rank'] > 1) {
    $stmt->bindValue(':amount', 50000, PDO::PARAM_INT);
} else {
    $stmt->bindValue(':amount', 0, PDO::PARAM_INT);
}
$stmt->bindValue(':time', time(), PDO::PARAM_STR);

//execution de la requete
$stmt->execute();

print 'Ok';
