<?PHP
require 'global.php';
$admin = "loc";

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">COMPTABLE</a></li>
    <li class="breadcrumb-item active">GESTION DES LOCATAIRES</li>
  </ul>
  <h1 class="page-header">
    Recherche un locataire par son nom <small style="font-size:11px;">appuyez sur entrer après saisie pour valider</small>
  </h1>

  <div class="search-result">

    <form class="" method="post">
      <input type="text" value="" placeholder="" name="user" class="form-control" id="typeahead" />
      <input type="submit" style="display:none;" name="recherche" value="">
    </form>


    <div class="search-result">

      <div class="search-result-list">


        <div class="search-result-item">
          <div class="search-result-content">

            <table class="table table-bordered">
              <tr class="thead-light">
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>Outils</th>
              </tr>

              <?php

              if (isset($_POST['recherche'])) {
                $query = $agp->query("SELECT * FROM users WHERE nom LIKE '%" . $_POST['user'] . "%' AND rank = 1 ORDER BY nom ASC LIMIT 0,10");
                while ($a =  $query->fetch()) {
              ?>

                  <tr>
                    <td> <?php echo $a['id']; ?></td>
                    <td> <?php echo $a['nom']; ?></td>

                    <td> <?php echo $a['email']; ?></td>
                    <td> <?php echo createPreview($a['adresse'], 28); ?></td>
                    <td> <?php echo $a['num']; ?></td>
                    <td>
                      <a href="#" data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" class="btn btn-primary">voir son historique de paiements</a>
                      <a href="sendBill?id=<?php echo $a['id'] ?>" style="color:white;margin-top:4px;" class="btn btn-warning">envoyer sa facture du mois</a>
                    </td>
                  </tr>

                  <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <form method="post">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Historique de paiements de ce locataire</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">

                            <?php
                            $query1 = $agp->prepare("SELECT * FROM paiement WHERE id_user = :uid AND paid = 1");
                            $query1->bindValue(":uid", $a['id'], PDO::PARAM_INT);
                            $query1->execute();
                            $row = $query1->rowCount();
                            ?>

                            <?php while ($recup = $query1->fetch()) {
                              $query9 = $agp->query("SELECT * FROM facture WHERE id = " . $recup['id_facture'] . "");
                              $yes = $query9->fetch();
                            ?>
                              <b> Facture #<?php echo $recup['id'] ?> <br>
                                Montant: <?php echo $yes['amount_due']; ?> FCFA <br> <b style="color:green;"><? php // echo getLast($recup['date']); 
                                                                                                              ?> Payé le <?php echo date("jS F, Y", $recup['date']); ?></b>
                                <hr>
                              <?php } ?>

                              <?php if ($row < 1) { ?>
                                Ce locataire n'a aucun paiement validé pour le moment.
                              <?php } ?>

                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fermer</button>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>





              <?php }
              }  ?>

          </div>
        </div>
        </table>

      </div>


    </div>

  </div>

</div>


<a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

</div>


<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="assets/js/app.min.js" type="c626bf297a22c733ff52101b-text/javascript"></script>

<script type="c626bf297a22c733ff52101b-text/javascript">
  (function(i, s, o, g, r, a, m) {
    i['GoogleAnalyticsObject'] = r;
    i[r] = i[r] || function() {
      (i[r].q = i[r].q || []).push(arguments)
    }, i[r].l = 1 * new Date();
    a = s.createElement(o),
      m = s.getElementsByTagName(o)[0];
    a.async = 1;
    a.src = g;
    m.parentNode.insertBefore(a, m)
  })(window, document, 'script', 'https://www.google-analytics.com/analytics.js', 'ga');

  ga('create', 'UA-53034621-1', 'auto');
  ga('send', 'pageview');
</script>
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js" data-cf-settings="c626bf297a22c733ff52101b-|49" defer=""></script>
</body>

</html>