<?PHP
require 'global.php';
$admin = "salaire";

require 'require/navigator.php';

if (isset($_POST['addC'])) {
  $id_user = $_POST['id_user'];
  $obj = $_POST['am'];


  //insérer les données dans la base de donnée
  $stmt = $agp->prepare("INSERT INTO salaire (id_user_salarie,amount,date) VALUES (:idu,:am,:tm)");
  $stmt->bindValue(':idu', $id_user, PDO::PARAM_INT);
  $stmt->bindValue(':am', $obj, PDO::PARAM_STR);
  $stmt->bindValue(':tm', time(), PDO::PARAM_STR);
  //execution de la requete
  $stmt->execute();

  $error = "La demande de paiement de ce salaire a bien été envoyé.";
}

?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">RESSOURCES HUMAINES</a></li>
    <li class="breadcrumb-item active">CALCUL DES SALAIRES</li>
  </ul>

  <?PHP if (isset($error)) { ?>
    <p class="alert alert-success animated fadein" role="alert">
      <?PHP echo $error; ?>
    </p>
  <?PHP } ?>

  <form method="post">
    <div class="form-group">
      <label for="formGroupExampleInput">Nom du salarié</label>
      <select class="form-control" name="id_user">
        <?php
        $query4 = $agp->query("SELECT * FROM users WHERE rank >= 3 AND rank < 7 ORDER BY rank ASC");
        while ($a =  $query4->fetch()) {
        ?>

          <option value="<?php echo $a['id']; ?>"><?php echo $a['nom']; ?> (<?php if ($a['rank'] == 1) {
                                                                              print "Locataire";
                                                                            } elseif ($a['rank'] == 2) {
                                                                              print "Bailleur";
                                                                            } elseif ($a['rank'] == 3) {
                                                                              print "RH";
                                                                            } elseif ($a['rank'] == 4) {
                                                                              print "Comptable";
                                                                            } elseif ($a['rank'] == 5) {
                                                                              print "Courtier";
                                                                            } elseif ($a['rank'] == 6) {
                                                                              print "Secrétaire";
                                                                            } elseif ($a['rank'] == 7) {
                                                                              print "Administrateur";
                                                                            }

                                                                            ?>)


          </option>

        <?php } ?>

      </select>

    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Montant à payer (FCFA)</label>
      <input type="number" name="am" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>



    <input type="submit" name="addC" class="btn btn-primary" value="Envoyer la demande de paiement de salaire au comptable">

  </form>



  <a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

</div>


<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="assets/js/app.min.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>


<script src="assets/plugins/apexcharts/dist/apexcharts.min.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>
<script src="assets/js/demo/dashboard.demo.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>

<script type="ce1c619037d28028e73aea7e-text/javascript">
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
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js" data-cf-settings="ce1c619037d28028e73aea7e-|49" defer=""></script>
<script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{"rayId":"5fa55fcebdc4f5c2","r":1,"version":"2020.11.6","si":10}'></script>
</body>

</html>