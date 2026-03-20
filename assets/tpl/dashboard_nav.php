<section id="breadcrumbs" class="breadcrumbs">
  <div class="container">

    <ol>
      <li><a href="<?php echo $url_site; ?>">Accueil</a></li>
      <li><?php echo $categ; ?></li>
    </ol>
    <h2><?php echo $name; ?></h2>

  </div>
</section>

<main id="main">

<section  id="decal-top" class="features">


    <div class="container">

      <div class="row">
<div class="col-lg-4">
  <div  class="icon-box mt-5 mt-lg-0">
    <!-- <i class="bx bx-receipt"></i> -->
    <ul style="border:1px solid #dfdfdf;border-radius:5px;" class="nav flex-column">
      <li style="font-size:22px;" class="nav-item">
        <a class="nav-link disabled" href="#">NAVIGATION</a>
      </li>
    <li class="nav-item">
        <?php if($id_page == "1") {?>
        <a id="tabIT" class="nav-link disabled" href="<?php echo $url_site; ?>/espace-client"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Mes informations personnelles</a>
        <?php } else { ?>
      <a id="move" class="nav-link active" href="<?php echo $url_site; ?>/espace-client?p">Mes informations personnelles</a>
    <?php } ?>
    </li>
  <?php if($compte['rank'] == 1) {?>
    <li class="nav-item">
        <?php if($id_page == "2") {?>
          <a id="tabIT" class="nav-link disabled"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Mes factures</a>
            <?php } else { ?>
      <a id="move"class="nav-link" href="<?php echo $url_site; ?>/facture?payer">Mes factures</a>
        <?php } ?>
    </li>
  <?php } ?>

    <?php if($compte['rank'] == 2) {?>
    <li class="nav-item">
      <?php if($id_page == "3") {?>
          <a id="tabIT" class="nav-link disabled"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Mes logements ajoutés</a>
    <?php } else {?>
      <a id="move" class="nav-link" href="<?php echo $url_site; ?>/logement_ajoute">Mes logements ajoutés</a>
        <?php } ?>
    </li>
     <?php } else { ?>
    <li class="nav-item">
      <?php if($id_page == "4") {?>
          <a id="tabIT" class="nav-link disabled"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Mes logements loués</a>
    <?php } else {?>
      <a id="move" class="nav-link" href="<?php echo $url_site; ?>/logement_loue">Mes logements loués</a>
        <?php } ?>
    </li>
      <?php } ?>
        <?php if($compte['rank'] == 1) {?>
    <li class="nav-item">
      <?php if($id_page == "5") {?>
        <a id="tabIT" class="nav-link disabled"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Historique des paiements</a>
    <?php } else {?>
      <a id="move" class="nav-link" href="<?php echo $url_site; ?>/historique_paiement">Historique des paiements</a>
      <?php }?>
    </li>
  <?php } ?>
    <li class="nav-item">
        <?php if($id_page == "6") {?>
        <a id="tabIT" class="nav-link disabled"> <i style="font-size:21px;color:grey;margin-top:1px;" class="fa fa-angle-right"></i>&nbsp; Mes réclamations</a>
    <?php } else {?>
      <a id="move" class="nav-link" href="<?php echo $url_site; ?>/reclamation">Mes réclamations</a>
    <?php }?>
    </li>

    <li class="nav-item">
      <a id="move" class="nav-link" data-toggle="modal" data-target="#logout" href="#">Déconnexion</a>
    </li>
    <!-- <li class="nav-item">
      <a class="nav-link disabled" href="#">Disabled</a>
    </li> -->
  </ul>
</div>  </div>


<!-- Modal -->
<div class="modal fade" id="logout" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Déconnexion</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Êtes-vous sûr de vouloir vous déconnecter du site?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        <button type="button" class="btn btn-primary" onclick="window.location.href='<?php echo $url_site; ?>/logout'">Oui</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
          <div id="decal" class="col-lg-8">
