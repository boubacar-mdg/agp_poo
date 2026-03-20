<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
if (!User::isLogged()) {
  Redirection::target($url_site . '/connexion');
}

// Catégorie
$categ = "Espace Client";

// Nom de la page
$name = "Réclamations";
$id_page = "6";

// Importation du header
include('assets/tpl/header.php');

// Importation du sous-menu
include('assets/tpl/dashboard_nav.php');

if (isset($_POST['addR'])) {
  $obj = $_POST['obj'];
  $mess = $_POST['mess'];


  //insérer les données dans la base de donnée
  $stmt = $agp->prepare("INSERT INTO reclamation (id_user,message,objet_recla,date) VALUES (:idu,:mess,:obj,:tm)");
  $stmt->bindValue(':idu', $compte['id'], PDO::PARAM_INT);
  $stmt->bindValue(':mess', $mess, PDO::PARAM_STR);
  $stmt->bindValue(':obj', $obj, PDO::PARAM_STR);
  $stmt->bindValue(':tm', time(), PDO::PARAM_STR);
  //execution de la requete
  $stmt->execute();

  $error = "La réclamation a bien été envoyée.";
}

?>
<h4>Mes réclamations</h4>
<input type="submit" style="border:0;float:right;margin-top:-35px;" id="payButton" data-toggle="modal" data-target="#modal" class="btn-about" value="Faire une nouvelle réclamation">
<br>

<?PHP if (isset($error)) { ?>
  <p class="alert alert-success animated fadein" role="alert">
    <?PHP echo $error; ?>
  </p>
<?PHP } ?>
<?php
$query = $agp->prepare("SELECT * FROM reclamation WHERE id_user = :uid");
$query->bindValue(":uid", $compte['id'], PDO::PARAM_INT);
$query->execute();
$row = $query->rowCount();
?>
<br>
<?php while ($recup = $query->fetch()) { ?>
  <b> <?php echo $recup['objet_recla'] ?> - <?php echo date("jS F, Y", $recup['date']); ?> <?php if ($recup['arch'] == 1) { ?> - <meissa style="color:red;">archivé</meissa>
    <?php } ?>
    <hr> <br>
  <?php } ?>

  <?php if ($row < 1) { ?>
    Vous n'avez aucune réclamation pour le moment.
  <?php } ?>

  <br>

  <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form method="post">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Nouvelle réclamation</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <input type="text" class="form-control" data-rule="email" name="obj" placeholder="Objet de la réclamation"> <br>

            <textarea name="mess" rows="8" cols="80" class="form-control" placeholder="Message"></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            <input type="submit" name="addR" class="btn btn-primary" value="Envoyer">
          </div>
        </div>
      </div>
    </form>
  </div>
  </div>
  </div>

  </div>
  </section><!-- End About Us Section -->
  <?php
  // Importation du footer
  include('assets/tpl/footer.php')
  ?>