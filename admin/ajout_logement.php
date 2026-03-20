<?PHP
require 'global.php';
$admin = "logement";

require 'require/navigator.php';

if (isset($_POST['upload'])) {
  $baille = $_POST['bailleur'];
  $adresse = $_POST['adresse'];
  $quartier = $_POST['quartier'];
  $commune = $_POST['commune'];
  $prix = $_POST['prix'];
  $type_logement = $_POST['type_logement'];
  $superficie = $_POST['superficie'];
  $description = $_POST['description'];
  $file1 = $_FILES['file1']['tmp_name'];
  $file2 = $_FILES['file2']['tmp_name'];
  $file3 = $_FILES['file3']['tmp_name'];
  $uploadTo = 'assets/logement/';

  if (!is_uploaded_file($file1)) {
    print "<div style='color:red;'> Le fichier est introuvable.</div>";
  }
  $fileExtension = $_FILES['file1']['type'];
  if (
    !strstr($fileExtension, 'jpg') &&
    !strstr($fileExtension, 'jpeg') &&
    !strstr($fileExtension, 'bmp') &&
    !strstr($fileExtension, 'gif') &&
    !strstr($fileExtension, 'pdf')
  ) {
    print "";
  }
  $nameFile1 = $_FILES['file1']['name'];
  $nameFile2 = $_FILES['file2']['name'];
  $nameFile3 = $_FILES['file3']['name'];
  if (!move_uploaded_file($file1, $uploadTo . $nameFile1)) {
    print "";
  }
  if (!move_uploaded_file($file2, $uploadTo . $nameFile2)) {
    print "";
  }
  if (!move_uploaded_file($file3, $uploadTo . $nameFile3)) {
    print "";
  }

  $img1 = "" . $uploadTo . "" . $nameFile1 . "";
  $img2 = "" . $uploadTo . "" . $nameFile2 . "";
  $img3 = "" . $uploadTo . "" . $nameFile3 . "";
  //insérer les données dans la base de donnée
  $stmt = $agp->prepare("INSERT INTO logement (id_bailleur,adresse,quartier,commune,prix,type_logement,superficie,description,img1,img2,img3,date_ajout) VALUES (:baille,:adresse,:quartier,:commune,:prix,:type_logement,:superficie,:description,:img1,:img2,:img3,:ajout)");
  $stmt->bindValue(':baille', $baille, PDO::PARAM_STR);
  $stmt->bindValue(':adresse', $adresse, PDO::PARAM_STR);
  $stmt->bindValue(':quartier', $quartier, PDO::PARAM_STR);
  $stmt->bindValue(':commune', $commune, PDO::PARAM_STR);
  $stmt->bindValue(':prix', $prix, PDO::PARAM_INT);
  $stmt->bindValue(':type_logement', $type_logement, PDO::PARAM_STR);
  $stmt->bindValue(':superficie', $superficie, PDO::PARAM_INT);
  $stmt->bindValue(':description', $description, PDO::PARAM_STR);
  $stmt->bindValue(':img1', $img1, PDO::PARAM_STR);
  $stmt->bindValue(':img2', $img2, PDO::PARAM_STR);
  $stmt->bindValue(':img3', $img3, PDO::PARAM_STR);
  $stmt->bindValue(':ajout', time(), PDO::PARAM_STR);

  //execution de la requete
  $stmt->execute();

  $error = "Le logement a bien été ajouté!";
}

?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">SECRETAIRE</a></li>
    <li class="breadcrumb-item active">AJOUTER UN LOGEMENT</li>
  </ul>

  <?PHP if (isset($error)) { ?>
    <p class="alert alert-success animated fadein" role="alert">
      <?PHP echo $error; ?>
    </p>
  <?PHP } ?>

  <form enctype="multipart/form-data" method="post">
    <div class="form-group">
      <label for="formGroupExampleInput">Adresse</label>
      <input type="text" name="adresse" class="form-control" id="formGroupExampleInput" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Quartier</label>
      <input type="text" name="quartier" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Commune</label>
      <input type="text" name="commune" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Prix</label>
      <input type="number" name="prix" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Type de logmenet</label>

      <select class="form-control" name="type_logement">
        <option value="Appartement">Appartement</option>
        <option value="Villa">Villa</option>
        <option value="Studio">Studio</option>

      </select>
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Superfice</label>
      <input type="number" name="superficie" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Description</label>
      <input type="text" name="description" class="form-control" id="formGroupExampleInput2" placeholder="">
    </div>

    <div class="form-group">
      <label for="rank">Nom du bailleur</label>
      <select class="form-control" name="bailleur">
        <?php
        $query4 = $agp->query("SELECT * FROM users WHERE rank = 2");
        while ($cour =  $query4->fetch()) {
        ?>

          <option value="<?php echo $cour['id']; ?>"><?php echo $cour['nom']; ?></option>

        <?php } ?>
      </select>
    </div>

    <div class="form-group">
      <label for="formGroupExampleInput2">Image 1</label>
      <input type="file" name="file1" class="form-control-file" id="exampleFormControlFile1" />
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Image 2</label>
      <input type="file" name="file2" class="form-control-file" id="exampleFormControlFile1" />
    </div>
    <div class="form-group">
      <label for="formGroupExampleInput2">Image 3</label>
      <input type="file" name="file3" class="form-control-file" id="exampleFormControlFile1" />
    </div>



    <input type="submit" name="upload" class="btn btn-primary" value="Ajouter le logement">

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