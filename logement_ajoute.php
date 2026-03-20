<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (!User::isLogged()) {
  Redirection::target($url_site . '/connexion');
}

// Vérification d'accès
if ($compte['rank'] != 2) {
  Redirection::target($url_site . '/logement_loue');
}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Logements ajoutés";
$id_page = "3";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

?>
<h4>Mes logements ajoutés</h4>
<?php
$query = $agp->prepare("SELECT * FROM logement WHERE id_bailleur = :uid");
$query->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
$query->execute();
$row = $query->rowCount();
?>
<br>
<?php while ($recup = $query->fetch()) { ?>
  <b> <?php echo $recup['adresse'] ?>, <?php echo $recup['quartier'] ?>, <?php echo $recup['commune'] ?></b> - <?php echo $recup['type_logement'] ?> <br>
  <?php echo createPreview($recup['description'], 90); ?> <br>
  <?php if ($recup['id_user'] == 0) { ?>
    <b style="color:red;">Non loué</b>
  <?php } else {

    $query1 = $agp->prepare("SELECT nom,prenom FROM users WHERE id = :ruid");
    $query1->bindValue(":ruid", $recup['id_user'], PDO::PARAM_INT);
    $query1->execute();
    $locataire = $query1->fetch();

  ?>

    <p style="color:green"> Loué par <b><?php echo $locataire['prenom'] ?> <?php echo $locataire['nom'] ?></b> </p>

  <?php } ?>
  <hr> <br>
<?php } ?>

<?php if ($row < 1) { ?>
  Vous n'avez aucun logement ajouté pour le moment.
<?php } ?>
</div>
</div>

</div>
</section><!-- End About Us Section -->
<?php
// Importation du footer
include('assets/tpl/footer.php')
?>