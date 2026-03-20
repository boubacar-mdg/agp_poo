<?PHP
require 'global.php';
$admin = "contrat";

require 'require/navigator.php'
?>

<div id="content" class="app-content">
  <ul class="breadcrumb">
    <li class="breadcrumb-item"><a href="#">SECRETAIRE</a></li>
    <li class="breadcrumb-item active">LISTE DES CONTRATS</li>
  </ul>
  <h1 class="page-header">
    Recherche le contrat d'un locataire par son nom <small style="font-size:11px;">appuyez sur entrer après saisie pour valider</small>
  </h1>

  <div class="search-result">

    <form class="" method="post">
      <input type="text" value="" placeholder="" name="user" class="form-control" id="typeahead" />
      <input type="submit" style="display:none;" name="recherche" value="">
    </form>


    <div class="search-result">

      <div class="search-result-list">


        <div class="search-result-item">
          <div class="search-result-content">

            <table class="table table-bordered">
              <tr class="thead-light">
                <th>Nom du locataire #</th>
                <th>Objet du contrat</th>
                <th>Nom du second membre</th>
                <th>Date de création</th>
                <th>Action</th>
              </tr>

              <?php

              if (isset($_POST['recherche'])) {
                $query = $agp->query("SELECT * FROM contrat WHERE id_user LIKE '%" . $_POST['user'] . "%' ORDER BY id_user ASC");
                while ($a =  $query->fetch()) {

                  if (isset($_POST[$a['id']])) {
                    $rank = $_POST[$a['id'] . 'rank'];
                    $nom = $_POST[$a['id'] . 'nom'];
                    $email = $_POST[$a['id'] . 'email'];
                    $num = $_POST[$a['id'] . 'num'];
                    $adresse = $_POST[$a['id'] . 'adresse'];
                    //insérer les données dans la base de donnée
                    //execution de la requete
                    $agp->query("UPDATE users SET rank = $rank, nom = '$nom', email = '$email', num = '$num', adresse = '$adresse' WHERE id = " . $a['id'] . "");

                    $error = "L'utilisateur du nom de " . $a['nom'] . " a bien été modifié.";
                  }

              ?>

                  <?php if (isset($_POST[$a['id'] . 'del'])) {

                    $sql_register = $agp->prepare("DELETE FROM users WHERE id = :idp ");
                    $sql_register->bindValue(':idp', $a['id'], PDO::PARAM_INT);
                    $sql_register->execute();

                    $error = "La demande de rendez-vous de " . $a['nom_client'] . " a bien été supprimée.";
                    //    Redirection::target($url_site.'/connexion');
                  } ?>

                  <tr class="thead-light">
                    <td> <?php echo $a['id_user']; ?></td>



                    </td>
                    <td> <?php echo $a['objet_contrat']; ?></td>

                    <td> <?php echo $a['nom_secondmembre']; ?></td>

                    <td> <?php echo date("jS F, Y", $a['date']); ?></td>

                    <td>

                      <input type="submit" onclick="location.href='viewContrat?nsm=<?php echo $a['nom_secondmembre']; ?>&date=<?php echo date("jS F, Y", $a['date']); ?>&nom=<?php echo $a['id_user']; ?>';" style="color:white;" class="btn btn-primary" data-toggle="modal" value="afficher le contrat">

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
                              <input value=" <?php echo $a['nom']  ?>" type="text" class="form-control" id="nom" name="<?php echo $a['id']; ?>nom" placeholder="Entrer votre nom">
                            </div>

                            <div class="form-group">
                              <label for="rank">Rôle:</label>
                              <select class="form-control" name="<?php echo $a['id']; ?>rank">
                                <option value="6" <?php if ($a['rank'] == 6) {
                                                    print "selected";
                                                  } ?>>Administrateur</option>
                                <option value="5" <?php if ($a['rank'] == 5) {
                                                    print "selected";
                                                  } ?>>Secrétaire</option>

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
                              <input type="email" value="<?php echo $a['email']  ?>" class="form-control" id="email" name="<?php echo $a['id']; ?>email" placeholder="Entrer votre email">
                            </div>
                            <div class="form-group">
                              <label for="adresse">Adresse:</label>
                              <input type="text" value=" <?php echo $a['adresse']  ?> " class="form-control" id="adresse" name="<?php echo $a['id']; ?>adresse" placeholder="Entrer votre adresse">
                            </div>

                            <div class="form-group">
                              <label for="num">Téléphone:</label>
                              <input type="tel" value=" <?php echo $a['num']  ?>" class="form-control" id="num" name="<?php echo $a['id']; ?>num" placeholder="Entrer votre numero" min="0" max="9">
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



              <?php }
              } ?>

          </div>
        </div>
        </table>


        <?PHP if (isset($error)) { ?>
          <p class="alert alert-success animated fadein" role="alert">
            <?PHP echo $error; ?>
          </p>
        <?PHP } ?>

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