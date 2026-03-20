<?PHP
require 'global.php';
$admin = "users";


$user = $_GET['user'];

require 'require/navigator.php'
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">ADMINISTRATEUR</a></li>
    <li class="breadcrumb-item active">GESTION DES UTILISATEURS</li>
  </ul>
  <h1 class="page-header">
    Recherche d'un compte avec le nom <small style="font-size:11px;">appuyez sur entrer après saisie pour valider</small>
  </h1>

  <div class="search-result">

    <?PHP if ($user == "success") { ?>
      <p class="alert alert-success animated fadein" role="alert">
        Le compte a bien été mis à jour
      </p>
    <?PHP } ?>

    <?PHP if ($user == "successdel") { ?>
      <p class="alert alert-success animated fadein" role="alert">
        Le compte a bien été supprimé
      </p>
    <?PHP } ?>

    <form>
      <input type="text" value="" placeholder="" name="user" class="form-control" id="typeahead" />
      <input type="submit" style="display:none;" value="">
    </form>


    <div class="search-result">

      <div class="search-result-list">


        <div class="search-result-item">
          <div class="search-result-content">

            <table class="table table-bordered">
              <tr class="thead-light">
                <th>#</th>
                <th>Rôle</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>IP</th>
                <th>Action</th>
              </tr>

              <?php

              //  if(isset($_POST['recherche'])) {
              $query = $agp->query("SELECT * FROM users WHERE nom LIKE '%" . $user . "%' ORDER BY nom ASC LIMIT 0,15");
              //}
              while ($a =  $query->fetch()) {

                if (isset($_POST[$a['id']])) {
                  $rank = $_POST['rank'];
                  $nom = $_POST['nom'];
                  $email = $_POST['email'];
                  $num = $_POST['num'];
                  $adresse = $_POST['adresse'];
                  //insérer les données dans la base de donnée
                  //execution de la requete
                  $agp->query("UPDATE users SET rank = $rank, nom = '$nom', email = '$email', num = '$num', adresse = '$adresse' WHERE id = " . $a['id'] . "");
                  Redi("users?user=success");
                }

              ?>

                <?php if (isset($_POST[$a['id'] . 'del'])) {

                  $sql_register = $agp->prepare("DELETE FROM users WHERE id = :idp ");
                  $sql_register->bindValue(':idp', $a['id'], PDO::PARAM_INT);
                  $sql_register->execute();

                  Redi("users?user=successdel");

                  //    Redirection::target($url_site.'/connexion');
                } ?>

                <tr class="thead-light">
                  <td> <?php echo $a['id']; ?></td>
                  <td> <?php
                        if ($a['rank'] == 1) {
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

                        ?>

                  </td>
                  <td> <?php echo $a['nom']; ?></td>

                  <td> <?php echo $a['email']; ?></td>
                  <td> <?php echo createPreview($a['adresse'], 25); ?></td>
                  <td> <?php echo $a['num']; ?></td>
                  <td> <?php echo $a['ip']; ?></td>
                  <td>

                    <input type="submit" style="color:white;" class="btn btn-primary" data-toggle="modal" data-target="#modal<?php echo $a['id']; ?>" value="modifier">
                    <form method="post">
                      <input type="submit" name="<?php echo $a['id']; ?>del" style="margin-top:4px;" class="btn btn-danger" value="supprimer">

                    </form>
                  </td>
                </tr>


                <div class="modal fade" id="modal<?php echo $a['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <form method="post">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel">Modification de #<?php echo $a['id']; ?></h5>
                          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                          </button>
                        </div>
                        <div class="modal-body">

                          <div class="form-group">
                            <label for="nom">Nom:</label>
                            <input value=" <?php echo $a['nom']  ?>" type="text" class="form-control" id="nom" name="nom" placeholder="Entrer votre nom">
                          </div>

                          <div class="form-group">
                            <label for="rank">Rôle:</label>
                            <select class="form-control" name="rank">
                              <option value="7" <?php if ($a['rank'] == 7) {
                                                  print "selected";
                                                } ?>>Administrateur</option>
                              <option value="6" <?php if ($a['rank'] == 6) {
                                                  print "selected";
                                                } ?>>Secrétaire</option>
                              <option value="5" <?php if ($a['rank'] == 5) {
                                                  print "selected";
                                                } ?>>Courtier</option>
                              <option value="4" <?php if ($a['rank'] == 4) {
                                                  print "selected";
                                                } ?>>Comptable</option>
                              <option value="3" <?php if ($a['rank'] == 3) {
                                                  print "selected";
                                                } ?>>RH</option>
                              <option value="2" <?php if ($a['rank'] == 2) {
                                                  print "selected";
                                                } ?>>Bailleur</option>
                              <option value="1" <?php if ($a['rank'] == 1) {
                                                  print "selected";
                                                } ?>>Locataire</option>
                            </select>
                          </div>

                          <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" value="<?php echo $a['email']  ?>" class="form-control" id="email" name="email" placeholder="Entrer votre email">
                          </div>
                          <div class="form-group">
                            <label for="adresse">Adresse:</label>
                            <input type="text" value=" <?php echo $a['adresse']  ?> " class="form-control" id="adresse" name="adresse" placeholder="Entrer votre adresse">
                          </div>

                          <div class="form-group">
                            <label for="num">Téléphone:</label>
                            <input type="tel" value=" <?php echo $a['num']  ?>" class="form-control" id="num" name="num" placeholder="Entrer votre numero" min="0" max="9">
                          </div>




                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                          <input type="submit" name="<?php echo $a['id']; ?>" class="btn btn-primary" value="Mettre à jour">
                        </div>
                      </div>
                    </div>
                  </form>
                </div>



              <?php } ?>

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