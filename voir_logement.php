<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
// if(!User::isLogged()){Redirection::target($url_site.'/connexion');}

// type
$logement = safe($_GET['logement']);

// Catégorie
$categ = "Logement";

// FETCH_ASSOC
$query = $agp->prepare("SELECT * FROM logement WHERE id = :id");
$query->bindValue(":id", $logement, PDO::PARAM_INT);
$query->execute();
$row = $query->rowCount();
$recup = $query->fetch();

// Nom de la page
$name = $recup['adresse'];

if (isset($_POST['rdv'])) {
  if (User::isLogged()) {
    $uid = $compte['id'];
    $num = $compte['num'];
    $nom = $compte['nom'];
    $email = $compte['email'];
  } else {
    $uid = 0;
    $num = safe($_POST['num']);
    $nom = safe($_POST['nc']);
    $email = safe($_POST['email']);
  }

  $sql_register = $agp->prepare("INSERT INTO rendez_vous (id_logement,id_user,date,num_client,nom_client,email) VALUES (:id,:uidd,:timer,:num,:nc,:mail)");
  $sql_register->bindValue(':id', $logement, PDO::PARAM_INT);
  $sql_register->bindValue(':uidd', $uid, PDO::PARAM_INT);
  $sql_register->bindValue(':timer', time(), PDO::PARAM_INT);
  $sql_register->bindValue(':num', $num, PDO::PARAM_INT);
  $sql_register->bindValue(':nc', $nom, PDO::PARAM_STR);
  $sql_register->bindValue(':mail', $email, PDO::PARAM_STR);
  $sql_register->execute();

  $error = "Votre demande de rendez-vous a bien été prise en compte! Le service concerné vous recontactera bientôt.";
  //    Redirection::target($url_site.'/connexion');
}

// Importation du header
include('assets/tpl/header.php');

?>

<link rel="stylesheet" href="<?php echo $url_site; ?>/assets/css/slider.css" type="text/css" />
<main id="main">
  <!-- ======= About Us Section ======= -->
  <section id="a-propos-de-nous" class="features">


    <div class="container">
      <br>

      <div class="section-title">
        <h2><?php echo $recup['adresse'] ?>, <?php echo $recup['quartier'] ?>, <?php echo $recup['commune'] ?></b></h2>
      </div>
      <?PHP if (isset($error)) { ?>
        <p style="width:1035px;" class="alert alert-success animated fadein" role="alert">
          <?PHP echo $error; ?>
        </p>
      <?PHP } ?>
      <div class="row">
        <div class="col-lg-6 order-2 order-lg-1" style="position:absolute;">
          <div style="width:500px;margin-left:-60px;" class="icon-box mt-5 mt-lg-0">
            <!-- <i class="bx bx-receipt"></i> -->
            <h4><?php echo $recup['type_logement'] ?> <?php echo $recup['superficie'] ?> m² - <?php echo $recup['prix'] ?> <?php echo $devise; ?></h4>
            <p> <?php echo $recup['description'] ?></p>
            <p> <b> <?php echo $recup['piece'] ?> </b></p>
            <input type="submit" style="border:0;margin-left:55px;" data-toggle="modal" data-target="#modal" class="btn-about" value="Demander un rendez-vous pour ce logement">

          </div>

        </div>

        <div style="margin-left:500px;" id="carouselExampleControls" class="carousel slide" data-ride="carousel">
          <div style="width:1100px;" class="carousel-inner">
            <div class="carousel-item active">
              <div class="image col-lg-6 order-1" style="width:1100px;border-radius: 7px;background-image: url('<?php echo $recup['img1'] ?>');"></div>
            </div>
            <div class="carousel-item">
              <div class="image col-lg-6 order-1" style="width:1100px;border-radius: 7px;background-image: url('<?php echo $recup['img2'] ?>');"></div>
            </div>
            <div class="carousel-item">
              <div class="image col-lg-6 order-1" style="width:1100px;border-radius: 7px;background-image: url('<?php echo $recup['img3'] ?>');"></div>
            </div>
          </div>
          <a style="margin-left:-45px;" class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
          </a>
          <a style="margin-right:500px;" class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
          </a>
        </div>
        <!-- <div id="mySlides" class="image col-lg-6 order-1 order-lg-2" style="border-radius: 7px;background-image: url('<?php echo $recup['img1'] ?>');"></div>
                <div id="mySlides" class="image col-lg-6 order-1 order-lg-2" style="border-radius: 7px;background-image: url('<?php echo $recup['img2'] ?>');"></div>
                  <div id="mySlides" class="image col-lg-6 order-1 order-lg-2" style="border-radius: 7px;background-image: url('<?php echo $recup['img3'] ?>');"></div> -->
      </div>

    </div>
  </section>



  <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form method="post">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <?php if (User::isLogged()) {  ?>
              <h5 class="modal-title" id="exampleModalLabel">Voulez vous confirmer votre demande de prise de rendez-vous pour ce logement?</h5>
            <?php } else { ?>
              <h5 class="modal-title" id="exampleModalLabel">Remplissez les champs-ci dessous pour prendre un rendez-vous</h5>
            <?php } ?>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <?php if (!User::isLogged()) {  ?>
            <div class="modal-body">
              <input type="text" class="form-control" data-rule="email" name="nc" placeholder="Nom complet"> <br>
              <input type="number" class="form-control" data-rule="email" name="num" placeholder="Numéro de téléphone"> <br>
              <input type="email" class="form-control" data-rule="email" name="email" placeholder="Adresse e-mail">
            </div>
          <?php } else { ?>
            <div class="modal-body">
              Votre nom: <?php echo $compte['nom']; ?> <br>
              Votre numéro: <?php echo $compte['num']; ?> <br>
              Votre adresse: <?php echo $compte['adresse'];  ?>
            </div>
          <?php } ?>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
            <input type="submit" name="rdv" class="btn btn-primary" value="Demander un rendez-vous">
          </div>
        </div>
      </div>
    </form>
  </div>

  <?php
  // Importation du footer
  include('assets/tpl/footer.php')
  ?>