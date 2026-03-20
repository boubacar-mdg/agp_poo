<?php
$rank = $_GET['rank'];
$nom =$_GET['nom'];
$email =$_GET['email'];
$num =$_GET['num'];
$adresse =$_GET['adresse'];
//insérer les données dans la base de donnée
//execution de la requete
$agp->query("UPDATE users SET rank = $rank, nom = '$nom', email = '$email', num = '$num', adresse = '$adresse' WHERE id = ".$a['id']."");
Redi("users?w=s&p=".$nom)

$error = "L'utilisateur du nom de ".$a['nom']." a bien été modifié.";
}

 ?>
