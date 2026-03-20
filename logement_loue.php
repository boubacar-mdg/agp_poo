<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (!User::isLogged()) {
  Redirection::target($url_site . '/connexion');
}

// Vérification d'accès
if ($compte['rank'] == 2) {
  Redirection::target($url_site . '/logement_ajoute');
}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Logements loués";
$id_page = "4";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

?>

<h4>Mes logements loués</h4>
<?php
$query = $agp->prepare("SELECT * FROM logement WHERE id_user = :uid");
$query->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
$query->execute();
$row = $query->rowCount();
?>
<br>
<?php while ($recup = $query->fetch()) { ?>
  <b> <?php echo $recup['adresse'] ?>, <?php echo $recup['quartier'] ?>, <?php echo $recup['commune'] ?></b> - <?php echo $recup['type_logement'] ?> <br>
  <?php echo createPreview($recup['description'], 90); ?> <br> Dernière date de facturation: <b> <?php echo date("jS F, Y", $recup['date_ajout']); ?></b>
  <hr> <br>
<?php } ?>

<?php if ($row < 1) { ?>
  Vous n'avez aucun logement loué pour le moment.
<?php } ?>
</div>
</div>

</div>
</section><!-- End About Us Section -->
<?php
// Importation du footer
include('assets/tpl/footer.php')
?>