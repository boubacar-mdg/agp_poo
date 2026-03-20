<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if(!User::isLogged()){Redirection::target($url_site.'/connexion');}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Factures";
$id_page = "2";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

$p = safe($_GET['payer']);

?>


            <h4>Mes factures</h4>

            <?php if($p == "true") { ?>
              <p class="alert alert-success animated fadein" role="alert">
               Le paiement de la facture a bien été envoyé et est en attente de validation.
               <br> Une fois validé, vous retrouverez le paiement dans votre <a href="historique_paiement">Historique de paiement</a>
              </p>
            <?php } ?>
             <br>
            <?php
            $query = $agp->prepare("SELECT * FROM facture WHERE id_user = :uid AND ifPaid = :ip");
            $query->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
            $query->bindValue(":ip", 0, PDO::PARAM_INT);
            $query->execute();
            $row = $query->rowCount();
              ?>

   <?php while($recup = $query->fetch()) {
     $query1 = $agp->prepare("SELECT * FROM logement WHERE id = :lid");
     $query1->bindValue(":lid", $recup['id_logement'], PDO::PARAM_INT);
     $query1->execute();
     $logement = $query1->fetch();
    ?>

    <?php
    if(isset($_POST[$recup['id']])){
      $sqlp = $agp->prepare("INSERT INTO paiement (id_user,id_facture,date) VALUES (:uid,:uf,:ud)");
      $sqlp->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
      $sqlp->bindValue(":uf", $recup['id'], PDO::PARAM_INT);
      $sqlp->bindValue(":ud", time(), PDO::PARAM_INT);
      $sqlp->execute();

      $sqlp1 = $agp->prepare("UPDATE facture SET ifPaid = 1 WHERE id = :factid");
      $sqlp1->bindValue(":factid", $recup['id'], PDO::PARAM_INT);
      $sqlp1->execute();

    Redi($url_site.'/facture?payer=true');
    }

 ?>

    <div class="modal fade" id="modal<?php echo $recup['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <form method="post">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Paiement sécurisée facture #<?php echo $recup['id']; ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <input type="number" class="form-control" data-rule="email" name="nom"  placeholder="Numéro de carte bancaire"> <br>
            <input type="number" class="form-control" data-rule="email" name="nom"  placeholder="Date d'expiration"> <br>
          <input type="number" class="form-control" data-rule="email" name="nom"  placeholder="CVV"> <br>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            <input type="submit" name="<?php echo $recup['id']; ?>" class="btn btn-primary" value="Payer">
          </div>
        </div>
      </div>
    </form>
    </div>

  <b> Facture #<?php echo $recup['id']; ?> </b> <br>
   <?php echo $logement['adresse'] ?>,  <?php echo $logement['quartier'] ?>,   <?php echo $logement['commune'] ?></b> - <?php echo $logement['type_logement'] ?> <br>
  Montant à payer: <b> <?php echo $recup['amount_due'] ?> <?php echo $devise; ?></b> <br>
  Date limite de paiement: <b>10 jours à partir du <?php echo date("jS F, Y", $recup['date']); ?></b>
<input type="submit" style="border:0;float:right;margin-top:-40px;" id="payButton" data-toggle="modal" data-target="#modal<?php echo $recup['id']; ?>" class="btn-about" value="Payer">

  <hr>
  <?php } ?>

  <?php if($row < 1 ) { ?>
  Vous n'avez aucune facture pour le moment.
  <?php } ?>
          </div>
        </div>

      </div>
  </section>
 <?php
 // Importation du footer
 include('assets/tpl/footer.php')
 ?>
