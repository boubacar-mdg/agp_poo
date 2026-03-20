<?PHP
require 'global.php';
$admin = "loc";

$p = $_GET['p'];
$w = $_GET['w'];
$u = $_GET['u'];

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">COMPTABLE</a></li>
    <li class="breadcrumb-item active">CONFIRMER UN PAIEMENT DE LOGEMENT</li>
  </ul>

  <?PHP if ($p == "s" or $w == "s") { ?>
    <p class="alert alert-success animated fadein" role="alert">
      Le paiement de la facture <b>#<?php echo $p ?> de <?php echo $u ?></b> a bien été confirmé.
    </p>
  <?PHP } ?>

  <table class="table table-bordered">
    <tr class="thead-light">
      <th># Numéro de facture</th>
      <th>Nom du client</th>
      <th>Date de paiement</th>
      <th>Validation</th>
    </tr>

    <?php
    $query = $agp->query("SELECT * FROM paiement WHERE paid = 0");
    while ($a =  $query->fetch()) {

      $query1 = $agp->query("SELECT * FROM users WHERE id = " . $a['id_user'] . "");
      $recup = $query1->fetch();
    ?>

      <tr>
        <td> <?php echo $a['id_facture']; ?></td>
        <td> <?php echo $recup['nom']; ?></td>

        <td> <?php echo date("jS F, Y", $a['date']); ?></td>
        <td>

          <button data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" class="btn btn-primary">confirmer le paiement</button>
          <a href="#" style="color:white;margin-top:4px;" class="btn btn-danger">signaler un paiement invalide</a>


        </td>
      </tr>

      <?php if (isset($_POST[$a['id']])) {

        $sql_register = $agp->prepare("UPDATE paiement SET paid = 1 WHERE id = :idd ");
        $sql_register->bindValue(':idd', $a['id'], PDO::PARAM_INT);
        $sql_register->execute();

        Redi("validPay?u=" . $recup['nom'] . "&w=s&p=" . $a['id_facture']);
        $error = "Le paiement de la facture #" . $a['id_facture'] . " a bien été validé.";
        //    Redirection::target($url_site.'/connexion');
      } ?>

      <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form method="post">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Avez-vous vérifié que vous avez bien reçu le paiement de la facture de <b><?php echo $recup['nom']; ?></b> <b>FACTURE N° #<?php echo $a['id_facture']; ?></b>?</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                <input type="submit" name="<?php echo $a['id']; ?>" class="btn btn-primary" value="Oui valider">
              </div>
            </div>
          </div>
        </form>
      </div>





    <?php }  ?>

  </table>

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