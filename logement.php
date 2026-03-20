<?php
// Importation du fichier d'accès global
require 'inc/backend.inc.php';

// Vérification de l'existence d'une session
// if(!User::isLogged()){Redirection::target($url_site.'/connexion');}

// type
$type = safe($_GET['type']);

// Catégorie
$categ = "Logement";

// Nom de la page
if ($type == "appartement") {
  $name = "Appartement";
  $title = "Nos appartements";
} elseif ($type == "villa") {
  $name = "Villa";
  $title = "Nos villas";
} elseif ($type == "studio") {
  $name = "Studio";
  $title = "Nos studios";
} elseif ($type == "all") {
  $name = "Nos logements";
  $title = "Nos logements";
}

// Importation du header
include('assets/tpl/header.php');

?>

<main id="main">
  <!-- ======= About Us Section ======= -->
  <section id="a-propos-de-nous" class="features">

    <style media="screen">
      .breakit {
        margin-top: 95px;
      }
    </style>

    <div class="container">

      <br>
      <div class="section-title">

        <h2><?php echo $title; ?></h2>
      </div>

      <div class="row">
        <div class="col-lg-12">
          <div class="icon-box mt-5 mt-lg-0">


            <?php
            $query = $agp->prepare("SELECT * FROM logement WHERE type_logement = :loge AND ifRented = 0");
            $query->bindValue(":loge", $type, PDO::PARAM_INT);
            $query->execute();
            $row = $query->rowCount();
            ?>


            <?php while ($recup = $query->fetch()) { ?>
              <img onclick="location.href='<?php echo $url_site; ?>/voir_logement?logement=<?php echo $recup['id'] ?>';" style="border-radius:7px;position:absolute;" src="<?php echo $recup['img1']; ?>" width="250" height="200" alt="">
              <div style="margin-left:300px;">
                <b> <a href="<?php echo $url_site; ?>/voir_logement?logement=<?php echo $recup['id'] ?>"> <?php echo $recup['adresse'] ?>, <?php echo $recup['quartier'] ?>, <?php echo $recup['commune'] ?></b> - <?php echo $recup['type_logement'] ?> </a> <br>
                <?php echo createPreview($recup['description'], 137); ?> <br>
                Prix: <?php echo $recup['prix']; ?> <?php echo $devise; ?> <br>
                <b>
                  Superficie: <?php echo $recup['superficie']; ?> m²
                  <input type="submit" onclick="location.href='<?php echo $url_site; ?>/voir_logement?logement=<?php echo $recup['id'] ?>';" style="border:0;position:absolute;margin-top:48px;margin-left:-140px;" class="btn-about" value="Voir plus &raquo;">
                  <div class="breakit"></div>
                </b>
              </div>
              <hr>
            <?php } ?>

            <?php if ($row < 1) { ?>
              0 <?php echo $type; ?> à afficher.
            <?php } ?>

          </div>
        </div>

      </div>
  </section><!-- End About Us Section -->

  <?php
  // Importation du footer
  include('assets/tpl/footer.php')
  ?>