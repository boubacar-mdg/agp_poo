<?PHP
require 'global.php';
$admin = "bill";

$id = $_GET['id'];

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">COMPTABLE</a></li>
    <li class="breadcrumb-item active">ENVOIE DES FACTURES</li>
  </ul>
  <br>

  <h3 class="text-white mt-n1 mb-1" style="color:grey;">
    <?php
    $query = $agp->query("SELECT * FROM logement WHERE id_user = " . $id . "");
    while ($a =  $query->fetch()) {

      if (isset($_POST[$a['id']])) {

        $sql_register = $agp->prepare("INSERT INTO facture (id_user,id_logement,amount_due,date) VALUES (:id_user,:id_logement,:amount_due,:date)");
        $sql_register->bindValue(':id_user', $id, PDO::PARAM_STR);
        $sql_register->bindValue(':id_logement', $a['id'], PDO::PARAM_STR);
        $sql_register->bindValue(':amount_due', $a['prix'], PDO::PARAM_INT);
        $sql_register->bindValue(':date', time(), PDO::PARAM_STR);
        //$sql_register->bindValue(':regDate', strftime('%A %d %B %Y, %H:%M'), PDO::PARAM_STR);
        $sql_register->execute();

        print '  <p style="color:green;">La facture pour le logement ci dessous a bien été envoyé</p>';
      }
    ?>

      <form style="color:grey;" class="" method="post">

        <?php echo $a['adresse']; ?>, <?php echo $a['quartier']; ?>, <?php echo $a['commune']; ?> - <input type="submit" class="btn btn-primary" name="<?php echo $a['id'] ?>" value="Envoyer la facture"> <br><br>

      </form>

    <?php
    }
    ?>

  </h3>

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