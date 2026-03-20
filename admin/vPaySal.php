<?PHP
require 'global.php';
$admin = "loc";

$p = $_GET['p'];
$w = $_GET['w'];

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">COMPTABLE</a></li>
    <li class="breadcrumb-item active">VALIDER UN PAIEMENT DE SALAIRE</li>
  </ul>

  <?PHP if ($p == "s" or $w == "s") { ?>
    <p class="alert alert-success animated fadein" role="alert">
      Le salaire de <b><?php echo $p ?></b> a bien été payé.
    </p>
  <?PHP } ?>


  <table class="table table-bordered">
    <tr class="thead-light">
      <th>Nom du salarié</th>
      <th>Rôle</th>
      <th>Date de demande paiement</th>
      <th>montant</th>
      <th>Validation</th>
    </tr>

    <?php
    $query = $agp->query("SELECT * FROM salaire WHERE fulfilled = 0");
    while ($a =  $query->fetch()) {

      $query1 = $agp->query("SELECT * FROM users WHERE id = " . $a['id_user_salarie'] . "");
      $recup = $query1->fetch();
    ?>

      <tr>
        <td> <?php echo $recup['nom']; ?></td>
        <td> <?php if ($recup['rank'] == 1) {
                print "Locataire";
              } elseif ($recup['rank'] == 2) {
                print "Bailleur";
              } elseif ($recup['rank'] == 3) {
                print "RH";
              } elseif ($recup['rank'] == 4) {
                print "Comptable";
              } elseif ($recup['rank'] == 5) {
                print "Courtier";
              } elseif ($recup['rank'] == 6) {
                print "Secrétaire";
              } elseif ($recup['rank'] == 7) {
                print "Administrateur";
              }

              ?></td>

        <td> <?php echo date("jS F, Y", $a['date']); ?></td>
        <td> <?php echo $a['amount']; ?> FCFA </td>
        <td>

          <button data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" class="btn btn-primary">valider le paiement</button>
          <a href="#" style="color:white;margin-top:4px;" class="btn btn-danger">signaler un paiement invalide</a>


        </td>
      </tr>



      <?php if (isset($_POST[$a['id']])) {

        $chq = $_POST['chq'];

        $sql_register = $agp->prepare("UPDATE salaire SET fulfilled = 1, cheque = :ch WHERE id = :idd ");
        $sql_register->bindValue(':idd', $a['id'], PDO::PARAM_INT);
        $sql_register->bindValue(':ch', $chq, PDO::PARAM_STR);
        $sql_register->execute();

        Redi("vPaySal?w=s&p=" . $recup['nom']);

        $error = "Le salaire a bien été validé.";
        //    Redirection::target($url_site.'/connexion');
      }

      ?>

      <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <form method="post">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">

                <h5 class="modal-title" id="exampleModalLabel">Confirmez vous le paiement de ce salaire?</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>

              <div class="modal-body">

                <div class="form-group">
                  <label for="email">Numéro du chèque:</label>
                  <input type="text" value="" class="form-control" id="email" name="chq" placeholder="Entrer le numéro du chèque">
                </div>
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