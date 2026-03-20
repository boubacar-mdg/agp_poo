<?PHP
require 'global.php';
$admin = "contrat";

require 'require/navigator.php';

if (isset($_POST['addC'])) {
  $id_user = $_POST['id_user'];
  $obj = $_POST['obj'];
  $nsm = $_POST['nsm'];


  //insérer les données dans la base de donnée
  $stmt = $agp->prepare("INSERT INTO contrat (id_user,objet_contrat,nom_secondmembre,date) VALUES (:id_user,:objet_contrat,:nom_secondmembre,:date)");
  $stmt->bindValue(':id_user', $id_user, PDO::PARAM_INT);
  $stmt->bindValue(':objet_contrat', $obj, PDO::PARAM_STR);
  $stmt->bindValue(':nom_secondmembre', $nsm, PDO::PARAM_STR);
  $stmt->bindValue(':date', time(), PDO::PARAM_STR);
  //execution de la requete
  $stmt->execute();

  $error = "Le contrat a bien été ajouté.";
}

?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">SECRETAIRE</a></li>
    <li class="breadcrumb-item active">ENREGISTRER UN NOUVEAU CONTRAT</li>
  </ul>

  <?PHP if (isset($error)) { ?>
    <p class="alert alert-success animated fadein" role="alert">
      <?PHP echo $error; ?>
    </p>
  <?PHP } ?>

  <form method="post">
    <div class="form-group">
      <label for="formGroupExampleInput">Nom du client</label>
      <select class="form-control" name="id_user">
        <?php
        $query4 = $agp->query("SELECT * FROM users WHERE rank = 1 ORDER BY nom ASC");
        while ($cour =  $query4->fetch()) {
        ?>

          <option value="<?php echo $cour['nom']; ?> #<?php echo $cour['id']; ?>"><?php echo $cour['nom']; ?></option>

        <?php } ?>

      </select>

    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Nom du second membre du contrat</label>
      <input type="text" name="nsm" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Objet du contrat</label>
      <input type="text" name="obj" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>


    <input type="submit" name="addC" class="btn btn-primary" value="Enregistrer le contrat">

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