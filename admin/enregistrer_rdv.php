<?PHP
require 'global.php';
$admin = "rdv";

require 'require/navigator.php';

if(isset($_POST['addRDV'])){
$nomC = $_POST['nom_client'];
$numC = $_POST['num_client'];
$emailC = $_POST['email_client'];
$dv = $_POST['date_visite'];
$hv = $_POST['h_visite'];
$courtier = $_POST['courtier'];
$logement = $_POST['logement'];

//insérer les données dans la base de donnée
$stmt = $agp->prepare("INSERT INTO rendez_vous (id_logement,date,nom_client,num_client,email,date_visite,h_visite,courtier,rdv_fixe) VALUES (:id_logement,:date,:nom_client,:num_client,:email,:date_visite,:h_visite,:courtier,:rdv_fixe)");
$stmt->bindValue(':id_logement', $logement, PDO::PARAM_INT);
$stmt->bindValue(':date', time(), PDO::PARAM_STR);
$stmt->bindValue(':nom_client', $nomC, PDO::PARAM_STR);
$stmt->bindValue(':num_client', $numC, PDO::PARAM_INT);
$stmt->bindValue(':email', $emailC, PDO::PARAM_STR);
$stmt->bindValue(':date_visite', $dv, PDO::PARAM_STR);
$stmt->bindValue(':h_visite', $hv, PDO::PARAM_STR);
$stmt->bindValue(':courtier', $courtier, PDO::PARAM_STR);
$stmt->bindValue(':rdv_fixe', 1, PDO::PARAM_INT);

//execution de la requete
$stmt->execute();

  $error = "Le rendez-vous a bien été fixé.";
}

?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
  <li class="breadcrumb-item"><a href="#">SECRETAIRE - COURTIER</a></li>
  <li class="breadcrumb-item active">ENREGISTRER UN RENDEZ-VOUS</li>
  </ul>

  <?PHP if(isset($error)) { ?>
   <p class="alert alert-success animated fadein" role="alert">
       <?PHP echo $error; ?>
   </p>
     <?PHP } ?>

    <form method="post">
  <div class="form-group">
    <label for="formGroupExampleInput">Nom du client</label>
    <input type="text" name="nom_client" class="form-control" id="formGroupExampleInput" placeholder="">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Numéro du client</label>
    <input type="number" name ="num_client" class="form-control" id="formGroupExampleInput2" placeholder="">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">E-mail du client</label>
    <input type="text" name ="email_client" class="form-control" id="formGroupExampleInput2" placeholder="">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Date de RV  (ex: jj/mm/aaaa)</label>
    <input type="text" name ="date_visite" class="form-control" id="formGroupExampleInput2" placeholder="">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Heure de RV (entre 9h et 13h OU 15 et 17h)</label>
    <input type="text" name ="h_visite" class="form-control" id="formGroupExampleInput2" placeholder="">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Courtier chargé de la visite</label>

           <select class="form-control" name="courtier">
             <?php
             $query4 = $agp->query("SELECT * FROM users WHERE rank = 5");
             while($cour =  $query4->fetch()) {
             ?>

               <option value="<?php echo $cour['id']; ?>"><?php echo $cour['nom']; ?></option>

             <?php } ?>

            </select>

    </div>

    <div class="form-group">
      <label for="formGroupExampleInput2">Adresse du logement</label>

             <select class="form-control" name="logement">
               <?php
               $query5 = $agp->query("SELECT * FROM logement ORDER BY adresse ASC");
               while($log =  $query5->fetch()) {
               ?>

                 <option value="<?php echo $log['id']; ?>"><?php echo $log['adresse']; ?>, <?php echo $log['quartier']; ?>, <?php echo $log['commune']; ?></option>

               <?php } ?>

              </select>

      </div>


      <input type="submit" name="addRDV" class="btn btn-primary" value="Enregistrer le rendez-vous">

</form>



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
