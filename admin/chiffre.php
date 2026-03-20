<?PHP
require 'global.php';
$admin = "chiffre";

require 'require/navigator.php';
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">COURTIER</a></li>
  <li class="breadcrumb-item active">CHIFFRES DE VENTE</li>
  </ul>
 <br>

  <h3 class="text-white mt-n1 mb-1"><?php

 $sql_register = $agp->prepare("SELECT * FROM rendez_vous WHERE courtier = :id AND rdv_effectue = 1");
 $sql_register->bindValue(':id', $compte1['id'], PDO::PARAM_INT);
 $sql_register->execute();
 $row = $sql_register->rowCount();
 $commi = 1000*$row;

  ?>
<p style="color:grey;" >  Vous avez effectué <b><?php echo $row; ?></b> visites  </p>
<p style="color:grey;" > Commission espéré = <b> <?php echo $commi ?> </b> FCFA</p>
</h3>

<a href="#" data-click="scroll-top" class="btn-scroll-top fade"><i class="fa fa-arrow-up"></i></a>

</div>


<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/app.min.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>


<script src="assets/plugins/apexcharts/dist/apexcharts.min.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>
<script src="assets/js/demo/dashboard.demo.js" type="ce1c619037d28028e73aea7e-text/javascript"></script>

<script type="ce1c619037d28028e73aea7e-text/javascript">
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-53034621-1', 'auto');
	  ga('send', 'pageview');

	</script>
<script src="https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js" data-cf-settings="ce1c619037d28028e73aea7e-|49" defer=""></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon='{"rayId":"5fa55fcebdc4f5c2","r":1,"version":"2020.11.6","si":10}'></script>
</body>
</html>
