<?PHP
require 'global.php';
$admin = "rdv";

$p = $_GET['p'];
$w = $_GET['w'];

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">SECRETAIRE - COURTIER</a></li>
    <li class="breadcrumb-item active">LISTE DES RENDEZ-VOUS</li>
  </ul>

  <?PHP if ($p == "s" or $w == "s") { ?>
    <p class="alert alert-success animated fadein" role="alert">
      Le visite du rendez-vous #<?php echo $p; ?> a bien été effectuée.
    </p>
  <?PHP } ?>


  <table class="table table-bordered">
    <tr class="thead-light">
      <th>#</th>
      <th>Nom du client</th>
      <th>Numéro du client</th>
      <th>Date RV</th>
      <th>Heure RV</th>
      <th>Courtier</th>
      <th>Logement à visiter</th>
      <th>Validation</th>
    </tr>

    <?php
    $query = $agp->query("SELECT * FROM rendez_vous WHERE rdv_fixe = 1 AND rdv_effectue = 0 ");
    while ($a =  $query->fetch()) {

      $query5 = $agp->query("SELECT * FROM logement WHERE id = " . $a['id_logement'] . "");
      $recup = $query5->fetch();

      $query7 = $agp->query("SELECT * FROM users WHERE id = " . $a['courtier'] . "");
      $recup1 = $query7->fetch();
    ?>

      <tr>
        <td><?php echo $a['id']; ?></td>
        <td> <?php echo $a['nom_client']; ?></td>
        <td> <?php echo $a['num_client']; ?></td>
        <td> <?php echo $a['date_visite']; ?></td>
        <td> <?php echo $a['h_visite']; ?></td>
        <td> <?php echo $recup1['nom']; ?></td>
        <td> <?php echo $recup['adresse']; ?>, <?php echo $recup['quartier']; ?>, <?php echo $recup['commune']; ?></td>

        <td>

          <button data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" class="btn btn-primary">valider que le rdv a bien été effectué</button>

        </td>
      </tr>

      <?php if (isset($_POST[$a['id']])) {

        $sql_register = $agp->prepare("UPDATE rendez_vous SET rdv_effectue = 1 WHERE id = :idd ");
        $sql_register->bindValue(':idd', $a['id'], PDO::PARAM_INT);
        $sql_register->execute();

        Redi("rdv?w=s&p=" . $a['id']);
        $error = "Le visite du rendez-vous #" . $a['id'] . " a bien été effectuée.";
        //    Redirection::target($url_site.'/connexion');
      } ?>

      <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form method="post">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Etes-vous sûr de vouloir définir ce rendez-vous comme étant bien effectué?</h5>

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