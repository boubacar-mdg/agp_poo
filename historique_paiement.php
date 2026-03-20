<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if(!User::isLogged()){Redirection::target($url_site.'/connexion');}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Historique de paiements";
$id_page = "5";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

?>

            <h4>Mes paiements validés</h4>
            <?php
            $query = $agp->prepare("SELECT * FROM paiement WHERE id_user = :uid AND paid = 1");
            $query->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
            $query->execute();
            $row = $query->rowCount();
              ?>
              <br>
   <?php while($recup = $query->fetch()) { ?>
  <b> Facture #<?php echo $recup['id'] ?> - <b style="color:green;"><?php// echo getLast($recup['date']); ?> Payé le <?php echo date("jS F, Y", $recup['date']); ?></b> <hr> <br>
<?php } ?>

<?php if($row < 1) { ?>
Vous n'avez aucun paiement pour le moment.
<?php } ?>
          </div>
        </div>

      </div>
  </section><!-- End About Us Section -->
 <?php
 // Importation du footer
 include('assets/tpl/footer.php')
 ?>
